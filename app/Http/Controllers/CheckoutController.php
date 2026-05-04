<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessOrderDeliveryJob;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use App\Services\CartService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(CartService $cart)
    {
        if ($cart->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
            'tax' => $cart->tax(),
            'total' => $cart->total(),
        ]);
    }

    public function process(Request $request, CartService $cart, StripeService $stripe)
    {
        $data = $request->validate([
            'billing_name' => 'required|string|max:255',
            'billing_email' => 'required|email|max:255',
            'billing_phone' => 'nullable|string|max:50',
            'billing_country' => 'nullable|string|max:100',
            'billing_city' => 'nullable|string|max:100',
            'billing_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:stripe,manual',
        ]);

        if ($cart->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($data, $cart) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'billing_name' => $data['billing_name'],
                'billing_email' => $data['billing_email'],
                'billing_phone' => $data['billing_phone'] ?? null,
                'billing_country' => $data['billing_country'] ?? null,
                'billing_city' => $data['billing_city'] ?? null,
                'billing_address' => $data['billing_address'] ?? null,
                'subtotal' => $cart->subtotal(),
                'tax' => $cart->tax(),
                'total' => $cart->total(),
                'currency' => \App\Models\Setting::get('currency', 'USD'),
                'status' => Order::STATUS_PENDING,
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart->items() as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'template_id' => $item->template_id,
                    'name' => $item->name,
                    'design_data' => $item->design_data,
                    'preview_image' => $item->preview_image,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'total' => $item->price * $item->quantity,
                    'width' => $item->width,
                    'height' => $item->height,
                ]);
            }

            return $order;
        });

        if ($data['payment_method'] === 'stripe' && config('services.stripe.secret')) {
            try {
                $session = $stripe->createCheckoutSession($order->load('items'));
                $cart->clear();
                return redirect()->away($session->url);
            } catch (\Throwable $e) {
                report($e);
                return redirect()->route('cart.index')->with('error', 'Payment gateway error: ' . $e->getMessage());
            }
        }

        $order->update([
            'status' => Order::STATUS_PAID,
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        Transaction::create([
            'order_id' => $order->id,
            'gateway' => 'manual',
            'amount' => $order->total,
            'currency' => $order->currency,
            'status' => 'succeeded',
            'type' => 'payment',
        ]);

        $cart->clear();
        ProcessOrderDeliveryJob::dispatch($order);

        return redirect()->route('checkout.success', $order)->with('success', 'Order placed!');
    }

    public function success(Request $request, Order $order)
    {
        if ($order->stripe_session_id && $request->query('session_id') === $order->stripe_session_id && $order->status !== Order::STATUS_PAID) {
            $order->update([
                'status' => Order::STATUS_PAID,
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            Transaction::firstOrCreate(
                ['order_id' => $order->id, 'gateway_transaction_id' => $order->stripe_session_id],
                [
                    'gateway' => 'stripe',
                    'amount' => $order->total,
                    'currency' => $order->currency,
                    'status' => 'succeeded',
                    'type' => 'payment',
                ]
            );

            ProcessOrderDeliveryJob::dispatch($order);
        }

        return view('checkout.success', ['order' => $order->load('items')]);
    }

    public function cancel(Order $order)
    {
        if ($order->status === Order::STATUS_PROCESSING) {
            $order->update(['status' => Order::STATUS_CANCELLED]);
        }

        return view('checkout.cancel', ['order' => $order]);
    }
}

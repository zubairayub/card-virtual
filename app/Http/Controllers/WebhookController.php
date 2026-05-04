<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessOrderDeliveryJob;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function stripe(Request $request, StripeService $stripe)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature', '');

        try {
            $event = $stripe->verifyWebhook($payload, $signature);
        } catch (\Throwable $e) {
            Log::warning('Stripe webhook verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderId = $session->metadata->order_id ?? null;
            $order = $orderId ? Order::find($orderId) : null;

            if ($order && $order->status !== Order::STATUS_PAID) {
                $order->update([
                    'status' => Order::STATUS_PAID,
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                    'stripe_payment_intent' => $session->payment_intent ?? null,
                ]);

                Transaction::firstOrCreate(
                    ['order_id' => $order->id, 'gateway_transaction_id' => $session->id],
                    [
                        'gateway' => 'stripe',
                        'amount' => $order->total,
                        'currency' => $order->currency,
                        'status' => 'succeeded',
                        'type' => 'payment',
                        'payload' => $session->toArray(),
                    ]
                );

                ProcessOrderDeliveryJob::dispatch($order);
            }
        }

        return response()->json(['received' => true]);
    }
}

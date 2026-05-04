<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items', 'transactions');

        return view('account.orders.show', compact('order'));
    }

    public function downloadItem(OrderItem $item)
    {
        $order = $item->order;
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($order->isPaid(), 403, 'Order is not paid yet.');

        if (! $item->generated_pdf_path || ! Storage::disk('local')->exists($item->generated_pdf_path)) {
            abort(404, 'Card file not yet generated. Please check your email or try again in a few minutes.');
        }

        return Storage::disk('local')->download(
            $item->generated_pdf_path,
            \Str::slug($item->name) . '.pdf'
        );
    }
}

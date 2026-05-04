@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account.sidebar />

        <div>
            <a href="{{ route('account.orders.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-600 hover:text-slate-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to orders
            </a>

            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="font-display text-3xl font-semibold text-slate-900">Order {{ $order->order_number }}</h1>
                    <p class="mt-1 text-sm text-slate-500">Placed on {{ $order->created_at->format('F j, Y · H:i') }}</p>
                </div>
                @php
                    $colors = [
                        'paid' => 'bg-emerald-100 text-emerald-700',
                        'pending' => 'bg-slate-100 text-slate-700',
                        'processing' => 'bg-amber-100 text-amber-700',
                        'failed' => 'bg-rose-100 text-rose-700',
                        'cancelled' => 'bg-rose-100 text-rose-700',
                        'refunded' => 'bg-sky-100 text-sky-700',
                    ];
                @endphp
                <span class="rounded-full px-3 py-1.5 text-xs font-medium {{ $colors[$order->status] ?? 'bg-slate-100 text-slate-700' }}">{{ ucfirst($order->status) }}</span>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <h2 class="font-display text-xl font-semibold">Items</h2>
                        <ul class="mt-5 divide-y divide-slate-100">
                            @foreach ($order->items as $item)
                                <li class="flex flex-wrap items-center gap-4 py-4">
                                    <div class="h-20 w-32 overflow-hidden rounded-xl border border-slate-100 bg-slate-50">
                                        <x-card-preview :design="$item->design_data" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-display text-base font-semibold">{{ $item->name }}</p>
                                        <p class="text-sm text-slate-500">Qty {{ $item->quantity }} · {{ $item->width }}×{{ $item->height }}</p>
                                        <p class="mt-2 font-semibold text-slate-900">${{ number_format($item->total, 2) }}</p>
                                    </div>
                                    @if ($order->isPaid())
                                        @if ($item->generated_pdf_path)
                                            <a href="{{ route('account.orders.download', $item) }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-600">Download PDF</a>
                                        @else
                                            <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-medium text-amber-700">Generating...</span>
                                        @endif
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($order->notes)
                        <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
                            <h2 class="font-display text-lg font-semibold">Order notes</h2>
                            <p class="mt-2 text-sm text-slate-600">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <h3 class="font-display text-lg font-semibold">Summary</h3>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($order->subtotal, 2) }}</dd></div>
                            @if ($order->tax > 0)<div class="flex justify-between"><dt>Tax</dt><dd>${{ number_format($order->tax, 2) }}</dd></div>@endif
                            <div class="flex justify-between border-t border-slate-100 pt-2 text-base font-semibold text-slate-900"><dt>Total</dt><dd>${{ number_format($order->total, 2) }}</dd></div>
                        </dl>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <h3 class="font-display text-lg font-semibold">Billing</h3>
                        <p class="mt-3 text-sm text-slate-700">{{ $order->billing_name }}</p>
                        <p class="text-sm text-slate-500">{{ $order->billing_email }}</p>
                        @if ($order->billing_phone)<p class="text-sm text-slate-500">{{ $order->billing_phone }}</p>@endif
                        @if ($order->billing_address)<p class="mt-2 text-sm text-slate-500">{{ $order->billing_address }}, {{ $order->billing_city }}, {{ $order->billing_country }}</p>@endif
                    </div>

                    @if ($order->transactions->isNotEmpty())
                        <div class="rounded-3xl border border-slate-200 bg-white p-6">
                            <h3 class="font-display text-lg font-semibold">Payment</h3>
                            <ul class="mt-3 space-y-2 text-xs text-slate-600">
                                @foreach ($order->transactions as $txn)
                                    <li class="flex justify-between rounded-xl bg-slate-50 px-3 py-2">
                                        <span class="capitalize">{{ $txn->gateway }} · {{ $txn->status }}</span>
                                        <span class="font-mono">${{ number_format($txn->amount, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

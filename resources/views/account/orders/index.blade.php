@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account.sidebar />

        <div>
            <h1 class="font-display text-3xl font-semibold text-slate-900 sm:text-4xl">My orders</h1>
            <p class="mt-2 text-slate-600">All your past orders and downloads.</p>

            @if ($orders->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <p class="font-display text-xl font-semibold">No orders yet</p>
                    <a href="{{ route('templates.index') }}" class="mt-5 inline-flex rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">Browse templates</a>
                </div>
            @else
                <div class="mt-8 space-y-4">
                    @foreach ($orders as $order)
                        <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Order</p>
                                    <a href="{{ route('account.orders.show', $order) }}" class="font-mono text-base font-semibold text-indigo-700 hover:underline">{{ $order->order_number }}</a>
                                    <p class="mt-1 text-xs text-slate-500">{{ $order->created_at->format('M j, Y · H:i') }}</p>
                                </div>
                                <div class="text-right">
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
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $colors[$order->status] ?? 'bg-slate-100 text-slate-700' }}">{{ ucfirst($order->status) }}</span>
                                    <p class="mt-2 font-display text-xl font-semibold">${{ number_format($order->total, 2) }}</p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-3 border-t border-slate-100 pt-4">
                                @foreach ($order->items as $item)
                                    <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/40 p-2">
                                        <div class="h-12 w-20 overflow-hidden rounded-lg bg-white">
                                            <x-card-preview :design="$item->design_data" />
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium">{{ $item->name }}</p>
                                            <p class="text-xs text-slate-500">Qty {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 flex justify-end gap-3">
                                <a href="{{ route('account.orders.show', $order) }}" class="text-sm font-semibold text-indigo-600 hover:underline">View details &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection

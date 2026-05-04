@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account.sidebar />

        <div class="space-y-6">
            <div>
                <h1 class="font-display text-3xl font-semibold text-slate-900 sm:text-4xl">Welcome back, {{ \Str::words(auth()->user()->name, 1, '') }}</h1>
                <p class="mt-2 text-slate-600">Here's what's happening with your account.</p>
            </div>

            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ([
                    ['label' => 'Total orders', 'value' => $stats['total_orders'], 'color' => 'bg-indigo-500'],
                    ['label' => 'Paid orders', 'value' => $stats['paid_orders'], 'color' => 'bg-emerald-500'],
                    ['label' => 'Pending', 'value' => $stats['pending_orders'], 'color' => 'bg-amber-500'],
                    ['label' => 'Total spent', 'value' => '$' . number_format($stats['total_spent'], 2), 'color' => 'bg-rose-500'],
                ] as $stat)
                    <div class="rounded-3xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl text-white {{ $stat['color'] }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m7 13 3-3 4 4 5-5"/></svg>
                            </span>
                        </div>
                        <p class="mt-4 text-xs font-medium uppercase tracking-wide text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-1 font-display text-2xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-semibold">Recent orders</h2>
                    <a href="{{ route('account.orders.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">View all &rarr;</a>
                </div>

                @if ($recentOrders->isEmpty())
                    <p class="mt-6 rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-500">You haven't placed any orders yet.</p>
                @else
                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3 text-left">Order</th>
                                    <th class="px-4 py-3 text-left">Items</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-3">
                                            <a href="{{ route('account.orders.show', $order) }}" class="font-mono font-semibold text-indigo-600">{{ $order->order_number }}</a>
                                            <p class="text-xs text-slate-500">{{ $order->created_at->diffForHumans() }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-slate-700">{{ $order->items->count() }}</td>
                                        <td class="px-4 py-3">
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
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format($order->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

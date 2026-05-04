@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="text-center">
        <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-emerald-100 text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="mt-6 font-display text-4xl font-semibold text-slate-900 sm:text-5xl">Thank you for your order!</h1>
        <p class="mt-3 text-slate-600">Your card files are being prepared and will be emailed to <span class="font-semibold text-slate-900">{{ $order->billing_email }}</span> within a few minutes.</p>
        <p class="mt-1 text-sm text-slate-500">Order number: <span class="font-mono font-semibold">{{ $order->order_number }}</span></p>
    </div>

    <div class="mt-12 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-display text-xl font-semibold">Order details</h2>
        <ul class="mt-5 divide-y divide-slate-100">
            @foreach ($order->items as $item)
                <li class="flex items-center gap-4 py-4">
                    <div class="h-16 w-28 overflow-hidden rounded-xl border border-slate-100 bg-slate-50">
                        <x-card-preview :design="$item->design_data" />
                    </div>
                    <div class="flex-1">
                        <p class="font-display text-base font-semibold">{{ $item->name }}</p>
                        <p class="text-sm text-slate-500">Qty {{ $item->quantity }} · {{ $item->width }} × {{ $item->height }}</p>
                    </div>
                    <p class="font-semibold text-slate-900">${{ number_format($item->total, 2) }}</p>
                </li>
            @endforeach
        </ul>

        <dl class="mt-6 space-y-2 border-t border-slate-100 pt-4 text-sm">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($order->subtotal, 2) }}</dd></div>
            @if ($order->tax > 0)<div class="flex justify-between"><dt>Tax</dt><dd>${{ number_format($order->tax, 2) }}</dd></div>@endif
            <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold text-slate-900">
                <dt>Total paid</dt><dd>${{ number_format($order->total, 2) }}</dd>
            </div>
        </dl>
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        @auth
            <a href="{{ route('account.orders.show', $order) }}" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600">View order in account</a>
        @endauth
        <a href="{{ route('templates.index') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Continue shopping</a>
    </div>
</section>
@endsection

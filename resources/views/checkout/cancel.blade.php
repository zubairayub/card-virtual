@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-20 text-center sm:px-6 lg:px-8">
    <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-amber-100 text-amber-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/><circle cx="12" cy="12" r="10"/></svg>
    </div>
    <h1 class="mt-6 font-display text-4xl font-semibold text-slate-900">Payment was cancelled</h1>
    <p class="mt-3 text-slate-600">No charges were made. Your order <span class="font-mono font-semibold">{{ $order->order_number }}</span> is on hold.</p>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ route('checkout.index') }}" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600">Try again</a>
        <a href="{{ route('cart.index') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back to cart</a>
    </div>
</section>
@endsection

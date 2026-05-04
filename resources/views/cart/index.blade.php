@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="font-display text-4xl font-semibold text-slate-900 sm:text-5xl">Your Cart</h1>
    <p class="mt-2 text-slate-600">{{ $items->count() }} {{ \Str::plural('item', $items->count()) }} ready to checkout.</p>

    @if ($items->isEmpty())
        <div class="mt-12 rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
            <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-slate-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
            </div>
            <p class="mt-6 font-display text-2xl font-semibold">Your cart is empty</p>
            <p class="mt-2 text-sm text-slate-500">Browse our templates to get started.</p>
            <a href="{{ route('templates.index') }}" class="mt-6 inline-flex rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white">Explore templates</a>
        </div>
    @else
        <div class="mt-10 grid gap-10 lg:grid-cols-[1fr_420px]">
            <div class="space-y-4">
                @foreach ($items as $item)
                    <article class="grid grid-cols-[120px_1fr_auto] items-center gap-5 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[160px_1fr_auto] sm:gap-6 sm:p-5">
                        <div class="overflow-hidden rounded-xl border border-slate-100 bg-slate-50">
                            <x-card-preview :design="$item->design_data" />
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ $item->template->category->name ?? 'Custom' }}</p>
                            <h3 class="mt-1 font-display text-lg font-semibold text-slate-900">{{ $item->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $item->width }} × {{ $item->height }} px · PDF + PNG</p>
                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <a href="{{ route('designer.edit', $item) }}" class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/></svg>
                                    Edit design
                                </a>
                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-rose-600 hover:text-rose-700">Remove</button>
                                </form>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-display text-xl font-semibold text-slate-900">${{ number_format($item->price * $item->quantity, 2) }}</p>
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="mt-3">
                                @csrf @method('PATCH')
                                <div class="inline-flex items-center rounded-full border border-slate-200 bg-white">
                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" class="grid h-8 w-8 place-items-center rounded-full text-slate-600 hover:bg-slate-100">−</button>
                                    <span class="w-8 text-center text-sm font-semibold">{{ $item->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ min(99, $item->quantity + 1) }}" class="grid h-8 w-8 place-items-center rounded-full text-slate-600 hover:bg-slate-100">+</button>
                                </div>
                            </form>
                        </div>
                    </article>
                @endforeach

                <form method="POST" action="{{ route('cart.clear') }}" class="text-right">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-slate-500 hover:text-rose-600">Clear cart</button>
                </form>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-display text-2xl font-semibold text-slate-900">Order summary</h2>

                    <dl class="mt-6 space-y-3 text-sm">
                        <div class="flex justify-between text-slate-700">
                            <dt>Subtotal</dt>
                            <dd>${{ number_format($subtotal, 2) }}</dd>
                        </div>
                        @if ($tax > 0)
                            <div class="flex justify-between text-slate-700">
                                <dt>Tax</dt>
                                <dd>${{ number_format($tax, 2) }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold text-slate-900">
                            <dt>Total</dt>
                            <dd>${{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <a href="{{ route('checkout.index') }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-600">
                        Proceed to checkout
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('templates.index') }}" class="mt-3 block text-center text-sm text-slate-600 hover:text-indigo-600">Continue shopping</a>

                    <ul class="mt-6 space-y-2 border-t border-slate-100 pt-5 text-xs text-slate-500">
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                            Secure checkout via Stripe
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                            Instant PDF delivery to your inbox
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                            Editable until checkout
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    @endif
</section>
@endsection

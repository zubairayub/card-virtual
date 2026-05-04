@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h1 class="font-display text-4xl font-semibold text-slate-900 sm:text-5xl">Checkout</h1>
    <p class="mt-2 text-slate-600">Almost there! Review your order and complete payment.</p>

    <form method="POST" action="{{ route('checkout.process') }}" class="mt-10 grid gap-10 lg:grid-cols-[1fr_420px]" x-data="{ method: '{{ config('services.stripe.secret') ? 'stripe' : 'manual' }}' }">
        @csrf
        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-semibold">Billing details</h2>
                <p class="mt-1 text-sm text-slate-500">We'll send your card files to this email.</p>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Full name</label>
                        <input type="text" name="billing_name" value="{{ old('billing_name', auth()->user()?->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        @error('billing_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-1">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Email address</label>
                        <input type="email" name="billing_email" value="{{ old('billing_email', auth()->user()?->email) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                        @error('billing_email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Phone (optional)</label>
                        <input type="text" name="billing_phone" value="{{ old('billing_phone', auth()->user()?->phone) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Country</label>
                        <input type="text" name="billing_country" value="{{ old('billing_country', auth()->user()?->country) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">City</label>
                        <input type="text" name="billing_city" value="{{ old('billing_city', auth()->user()?->city) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Address (optional)</label>
                        <input type="text" name="billing_address" value="{{ old('billing_address', auth()->user()?->address) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Order notes (optional)</label>
                        <textarea name="notes" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-semibold">Payment method</h2>
                <p class="mt-1 text-sm text-slate-500">Choose how you'd like to pay.</p>

                <div class="mt-5 space-y-3">
                    <label :class="method === 'stripe' ? 'border-indigo-500 bg-indigo-50/50' : 'border-slate-200 hover:bg-slate-50'" class="flex cursor-pointer items-start gap-4 rounded-2xl border-2 p-4 transition">
                        <input type="radio" name="payment_method" value="stripe" x-model="method" class="mt-1" {{ config('services.stripe.secret') ? '' : 'disabled' }}>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-slate-900">Credit / Debit card (Stripe)</p>
                                <div class="flex items-center gap-1 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-9" viewBox="0 0 36 24" fill="currentColor"><rect width="36" height="24" rx="4"/></svg>
                                </div>
                            </div>
                            <p class="mt-1 text-sm text-slate-600">Visa, Mastercard, Amex. Secured by Stripe.</p>
                            @if (! config('services.stripe.secret'))
                                <p class="mt-2 text-xs text-amber-600">Stripe is not configured yet. Set STRIPE_SECRET in .env to enable.</p>
                            @endif
                        </div>
                    </label>

                    <label :class="method === 'manual' ? 'border-indigo-500 bg-indigo-50/50' : 'border-slate-200 hover:bg-slate-50'" class="flex cursor-pointer items-start gap-4 rounded-2xl border-2 p-4 transition">
                        <input type="radio" name="payment_method" value="manual" x-model="method" class="mt-1">
                        <div class="flex-1">
                            <p class="font-semibold text-slate-900">Demo / Manual payment</p>
                            <p class="mt-1 text-sm text-slate-600">For testing only. Order will be marked as paid immediately and PDFs generated.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-2xl font-semibold">Order summary</h2>

                <ul class="mt-5 max-h-[280px] space-y-3 overflow-y-auto pr-1">
                    @foreach ($items as $item)
                        <li class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/50 p-2 pr-3">
                            <div class="h-12 w-20 overflow-hidden rounded-lg bg-white">
                                <x-card-preview :design="$item->design_data" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $item->name }}</p>
                                <p class="text-xs text-slate-500">Qty {{ $item->quantity }}</p>
                            </div>
                            <p class="text-sm font-semibold text-slate-900">${{ number_format($item->price * $item->quantity, 2) }}</p>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-6 space-y-2 border-t border-slate-100 pt-5 text-sm">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($subtotal, 2) }}</dd></div>
                    @if ($tax > 0)<div class="flex justify-between"><dt>Tax</dt><dd>${{ number_format($tax, 2) }}</dd></div>@endif
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold text-slate-900">
                        <dt>Total</dt><dd>${{ number_format($total, 2) }}</dd>
                    </div>
                </dl>

                <button type="submit" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-600">
                    Place order
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </button>

                <p class="mt-4 text-center text-xs text-slate-500">By placing the order you agree to our terms.</p>
            </div>
        </aside>
    </form>
</section>
@endsection

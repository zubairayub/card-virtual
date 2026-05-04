@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="text-center">
        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Contact</p>
        <h1 class="mt-3 font-display text-5xl font-semibold text-slate-900">Get in touch</h1>
        <p class="mx-auto mt-4 max-w-xl text-slate-600">Questions about an order, custom designs, or partnerships? We're here to help.</p>
    </div>

    <div class="mt-12 grid gap-8 lg:grid-cols-[1fr_2fr]">
        <div class="space-y-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Email</p>
                <p class="mt-2 text-base font-medium">{{ \App\Models\Setting::get('site_email') }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Phone</p>
                <p class="mt-2 text-base font-medium">{{ \App\Models\Setting::get('site_phone') }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Address</p>
                <p class="mt-2 text-sm">{{ \App\Models\Setting::get('site_address') }}</p>
            </div>
        </div>

        <form class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Your name</label>
                    <input type="text" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Email</label>
                    <input type="email" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Subject</label>
                    <input type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-slate-600">Message</label>
                    <textarea rows="5" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="button" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-600">Send message</button>
                    <p class="mt-3 text-xs text-slate-500">We'll get back to you within 24 hours.</p>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

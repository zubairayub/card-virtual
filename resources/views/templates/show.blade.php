@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <nav class="mb-6 flex items-center gap-1.5 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-slate-900">Home</a>
        <span>/</span>
        <a href="{{ route('templates.index') }}" class="hover:text-slate-900">Templates</a>
        <span>/</span>
        <a href="{{ route('templates.index', ['category' => $template->category->slug]) }}" class="hover:text-slate-900">{{ $template->category->name }}</a>
        <span>/</span>
        <span class="font-medium text-slate-700">{{ $template->name }}</span>
    </nav>

    <div class="grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-xl shadow-slate-900/5">
                <x-card-preview :design="$template->design_data" />
            </div>

            <div class="mt-6 grid grid-cols-3 gap-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Dimensions</p>
                    <p class="mt-1 font-display text-lg font-semibold text-slate-900">{{ $template->width }} × {{ $template->height }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Format</p>
                    <p class="mt-1 font-display text-lg font-semibold text-slate-900">PDF + PNG</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Editable</p>
                    <p class="mt-1 font-display text-lg font-semibold text-slate-900">Fully</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">{{ $template->category->name }}</p>
            <h1 class="mt-2 font-display text-4xl font-semibold text-slate-900">{{ $template->name }}</h1>

            <div class="mt-4 flex items-baseline gap-3">
                <p class="font-display text-4xl font-semibold text-slate-900">${{ number_format($template->price, 2) }}</p>
                @if ($template->compare_price && $template->compare_price > $template->price)
                    <p class="text-lg text-slate-400 line-through">${{ number_format($template->compare_price, 2) }}</p>
                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">Save {{ $template->discount_percentage }}%</span>
                @endif
            </div>

            <p class="mt-6 leading-relaxed text-slate-600">{{ $template->description }}</p>

            <ul class="mt-6 space-y-2 text-sm text-slate-700">
                @foreach (['Fully customizable text & colors', 'High resolution print-ready PDF', 'Instant email delivery', 'Lifetime access in your account'] as $feature)
                    <li class="flex items-center gap-2">
                        <span class="grid h-5 w-5 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                        </span>
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('designer.customize', $template) }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 hover:bg-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/></svg>
                    Customize this card
                </a>
            </div>

            @if ($template->tags && count($template->tags) > 0)
                <div class="mt-8">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tags</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($template->tags as $tag)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700">#{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <h2 class="font-display text-3xl font-semibold text-slate-900">You may also like</h2>
    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($related as $item)
            <x-template-card :template="$item" />
        @endforeach
    </div>
</section>
@endif
@endsection

@extends('layouts.storefront')

@section('content')
<section class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10 gradient-mesh"></div>
    <div class="absolute inset-0 -z-10 [background:radial-gradient(white_30%,transparent_70%)] opacity-60"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 md:py-28 lg:grid-cols-2 lg:px-8">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/70 px-3 py-1 text-xs font-semibold tracking-wide text-slate-700 shadow-sm backdrop-blur">
                <span class="grid h-2 w-2 place-items-center rounded-full bg-emerald-500"></span>
                <span>Trusted by 12,500+ creators</span>
            </div>
            <h1 class="mt-5 text-balance font-display text-5xl font-semibold leading-tight text-slate-900 sm:text-6xl md:text-7xl">
                Design any card
                <span class="bg-gradient-to-r from-indigo-600 via-violet-600 to-pink-500 bg-clip-text text-transparent">in minutes</span>
            </h1>
            <p class="mt-6 max-w-xl text-balance text-lg leading-relaxed text-slate-600">
                Pick a stunning template or start from a blank canvas. Edit text, change colors, and instantly receive a print-ready PDF in your inbox after checkout.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('templates.index') }}" class="group inline-flex items-center gap-2 rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:bg-indigo-600">
                    Browse templates
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('designer.blank') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white/70 px-6 py-3 text-sm font-semibold text-slate-700 backdrop-blur hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                    Start from scratch
                </a>
            </div>

            <div class="mt-10 flex items-center gap-6 text-sm">
                <div class="flex -space-x-2">
                    @foreach (['F87171', '60A5FA', 'A78BFA', 'FBBF24'] as $i => $c)
                        <span class="h-9 w-9 rounded-full border-2 border-white bg-[#{{ $c }}] grid place-items-center text-xs font-bold text-white">{{ chr(65 + $i) }}</span>
                    @endforeach
                </div>
                <div>
                    <div class="flex items-center gap-1 text-amber-500">
                        @for ($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="m12 2 2.9 6.4 7.1.6-5.4 4.7 1.7 6.9L12 17.3l-6.3 3.3 1.7-6.9L2 9l7.1-.6L12 2z"/></svg>
                        @endfor
                    </div>
                    <p class="text-slate-600">4.9/5 from 2,300+ reviews</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -left-8 top-8 -rotate-6 transform rounded-3xl shadow-2xl shadow-indigo-500/20" style="width: 360px;">
                @if ($featured->isNotEmpty())
                    <x-card-preview :design="$featured->first()->design_data" class="rounded-3xl border border-white" />
                @endif
            </div>
            <div class="relative ml-12 mt-20 rotate-3 transform rounded-3xl shadow-2xl shadow-pink-500/20" style="width: 380px;">
                @if ($featured->count() > 1)
                    <x-card-preview :design="$featured->skip(1)->first()->design_data" class="rounded-3xl border border-white" />
                @endif
            </div>
            <div class="absolute -right-4 top-44 rotate-12 transform rounded-2xl bg-white p-3 shadow-xl ring-1 ring-slate-200/60">
                <div class="flex items-center gap-3">
                    <div class="grid h-10 w-10 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">PDF delivered</p>
                        <p class="text-xs text-slate-500">to your inbox in seconds</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-slate-200/80 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-center text-xs font-semibold uppercase tracking-widest text-slate-400">As featured in</p>
        <div class="mt-6 grid grid-cols-2 items-center gap-6 opacity-60 sm:grid-cols-3 lg:grid-cols-6">
            @foreach (['Forbes', 'TechCrunch', 'Wired', 'The Verge', 'Mashable', 'Inc.'] as $brand)
                <p class="text-center font-display text-xl font-bold text-slate-700">{{ $brand }}</p>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Browse</p>
            <h2 class="mt-2 font-display text-3xl font-semibold text-slate-900 sm:text-4xl">Shop by occasion</h2>
        </div>
        <a href="{{ route('templates.index') }}" class="hidden text-sm font-semibold text-indigo-600 hover:underline sm:block">View all categories &rarr;</a>
    </div>

    <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($categories as $category)
            <a href="{{ route('templates.index', ['category' => $category->slug]) }}"
               class="group relative overflow-hidden rounded-3xl border border-slate-200 p-6 transition hover:-translate-y-1 hover:shadow-xl"
               style="background: linear-gradient(135deg, {{ $category->color }}15, {{ $category->color }}05);">
                <div class="mb-12 inline-flex h-12 w-12 items-center justify-center rounded-2xl text-white shadow-lg" style="background:{{ $category->color }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3 class="font-display text-xl font-semibold text-slate-900">{{ $category->name }}</h3>
                <p class="mt-1 text-sm text-slate-600">{{ $category->templates_count ?? 0 }} templates</p>
                <span class="absolute right-4 top-4 grid h-8 w-8 place-items-center rounded-full border border-slate-200 bg-white opacity-0 transition group-hover:opacity-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </span>
            </a>
        @endforeach
    </div>
</section>

@if ($featured->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-pink-500">Featured</p>
            <h2 class="mt-2 font-display text-3xl font-semibold text-slate-900 sm:text-4xl">Hand-picked designs</h2>
        </div>
        <a href="{{ route('templates.index') }}" class="hidden text-sm font-semibold text-indigo-600 hover:underline sm:block">View all &rarr;</a>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($featured as $template)
            <x-template-card :template="$template" />
        @endforeach
    </div>
</section>
@endif

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-[2rem] bg-slate-950 px-6 py-16 sm:px-12 lg:px-20 lg:py-20 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-pink-500/20 blur-3xl"></div>

        <div class="relative grid items-center gap-10 lg:grid-cols-2">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-300">How it works</p>
                <h2 class="mt-3 font-display text-4xl font-semibold text-white sm:text-5xl">From idea to inbox in 3 simple steps.</h2>
                <p class="mt-5 max-w-lg text-base text-slate-300">No design skills required. Our intuitive editor lets you make beautiful cards faster than ever.</p>
            </div>
            <div class="space-y-4">
                @foreach ([
                    ['title' => 'Pick a template', 'desc' => 'Hundreds of professionally designed templates for every occasion.'],
                    ['title' => 'Customize freely', 'desc' => 'Change text, colors, and layout. Live preview as you edit.'],
                    ['title' => 'Pay & receive instantly', 'desc' => 'Secure checkout. Print-ready PDF emailed within seconds.'],
                ] as $i => $step)
                    <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-indigo-500 to-pink-500 font-display text-lg font-bold text-white">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-semibold text-white">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-sm text-slate-300">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if ($popular->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-emerald-500">Trending</p>
            <h2 class="mt-2 font-display text-3xl font-semibold text-slate-900 sm:text-4xl">Most popular this month</h2>
        </div>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($popular as $template)
            <x-template-card :template="$template" />
        @endforeach
    </div>
</section>
@endif

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-[2rem] border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-pink-50 px-6 py-16 text-center sm:px-12">
        <h2 class="font-display text-4xl font-semibold text-slate-900 sm:text-5xl">Ready to make something beautiful?</h2>
        <p class="mx-auto mt-4 max-w-xl text-slate-600">Join thousands of users creating stunning custom cards every day.</p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('templates.index') }}" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 hover:bg-indigo-600">Start designing</a>
            <a href="{{ route('register') }}" class="rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Create an account</a>
        </div>
    </div>
</section>
@endsection

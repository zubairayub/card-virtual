@extends('layouts.storefront')

@section('content')
<section class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10 gradient-mesh"></div>
    <div class="mx-auto max-w-5xl px-4 py-24 text-center sm:px-6 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">About</p>
        <h1 class="mt-3 font-display text-5xl font-semibold text-slate-900 sm:text-6xl">Beautiful cards, made simple.</h1>
        <p class="mx-auto mt-6 max-w-2xl text-balance text-lg text-slate-600">CardVirtual is on a mission to make professional card design accessible to everyone. No design skills required - just pick a template, customize, and download.</p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['title' => '500+', 'subtitle' => 'Templates', 'desc' => 'Hand-crafted by professional designers'],
            ['title' => '12K+', 'subtitle' => 'Happy customers', 'desc' => 'Across 80+ countries worldwide'],
            ['title' => '4.9★', 'subtitle' => 'Average rating', 'desc' => 'From verified user reviews'],
            ['title' => '99.9%', 'subtitle' => 'Uptime', 'desc' => 'Reliable delivery, every time'],
        ] as $stat)
            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <p class="font-display text-4xl font-semibold text-slate-900">{{ $stat['title'] }}</p>
                <p class="mt-2 text-sm font-semibold text-indigo-600">{{ $stat['subtitle'] }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $stat['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-5xl px-4 pb-24 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-pink-50 p-10">
        <h2 class="font-display text-3xl font-semibold text-slate-900">Our values</h2>
        <div class="mt-8 grid gap-6 sm:grid-cols-3">
            @foreach ([
                ['title' => 'Beautiful by default', 'desc' => 'Templates designed by professionals so you always look great.'],
                ['title' => 'Effortless to use', 'desc' => 'Our editor is intuitive enough for anyone to master in minutes.'],
                ['title' => 'Delivered fast', 'desc' => 'Print-ready PDFs in your inbox the moment you check out.'],
            ] as $value)
                <div>
                    <h3 class="font-display text-lg font-semibold text-slate-900">{{ $value['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $value['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

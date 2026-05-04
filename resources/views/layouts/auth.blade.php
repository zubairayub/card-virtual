<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sign in' }} · {{ \App\Models\Setting::get('site_name', 'CardVirtual') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|playfair-display:600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-slate-950 lg:block">
            <div class="absolute -right-20 -top-20 h-96 w-96 rounded-full bg-indigo-500/30 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-20 h-[28rem] w-[28rem] rounded-full bg-pink-500/30 blur-3xl"></div>

            <div class="relative flex h-full flex-col justify-between p-10 text-white">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-2xl">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-pink-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18"/></svg>
                    </span>
                    {{ \App\Models\Setting::get('site_name', 'CardVirtual') }}
                </a>

                <div class="max-w-md">
                    <p class="text-xs font-semibold uppercase tracking-widest text-indigo-300">Welcome to {{ \App\Models\Setting::get('site_name', 'CardVirtual') }}</p>
                    <h2 class="mt-3 font-display text-4xl font-semibold leading-tight">Beautiful cards, designed in minutes.</h2>
                    <p class="mt-4 text-slate-300">Pick a stunning template, customize freely, and receive a print-ready PDF the moment you check out.</p>

                    <div class="mt-8 flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <div class="flex -space-x-2">
                            @foreach (['F87171','60A5FA','A78BFA','FBBF24'] as $i => $c)
                                <span class="h-8 w-8 rounded-full border-2 border-slate-900 bg-[#{{ $c }}]"></span>
                            @endforeach
                        </div>
                        <p class="text-sm text-slate-200">Trusted by 12,500+ creators worldwide</p>
                    </div>
                </div>

                <p class="text-xs text-slate-500">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'CardVirtual') }}. All rights reserved.</p>
            </div>
        </div>

        <div class="flex items-center justify-center px-4 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2 text-sm font-medium text-slate-700 lg:hidden">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-pink-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="3"/></svg>
                    </span>
                    {{ \App\Models\Setting::get('site_name', 'CardVirtual') }}
                </a>

                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>

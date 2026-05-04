<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? \App\Models\Setting::get('site_name', 'CardVirtual') }} - {{ \App\Models\Setting::get('site_tagline') }}</title>
    <meta name="description" content="{{ \App\Models\Setting::get('site_tagline', 'Design beautiful cards online') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|playfair-display:400,500,600,700,800,900|figtree:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-50: #eef2ff;
            --brand-100: #e0e7ff;
            --brand-500: #6366f1;
            --brand-600: #4f46e5;
            --brand-700: #4338ca;
            --ink-900: #0f172a;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
        .text-balance { text-wrap: balance; }
        .gradient-mesh {
            background-image:
                radial-gradient(at 0% 0%, rgba(99,102,241,0.18) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236,72,153,0.15) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(14,165,233,0.18) 0px, transparent 50%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
        }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    @stack('head')
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

    <x-storefront.navbar />

    <main id="main" class="min-h-[60vh]">
        @if (session('success'))
            <div class="fixed top-24 right-4 z-50 max-w-sm rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-lg" x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,4000)">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="fixed top-24 right-4 z-50 max-w-sm rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-lg" x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,5000)">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <x-storefront.footer />

    @stack('scripts')
</body>
</html>

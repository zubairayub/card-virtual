@php
    $cartCount = app(\App\Services\CartService::class)->count();
    $siteName = \App\Models\Setting::get('site_name', 'CardVirtual');
@endphp
<header x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 8"
        :class="scrolled ? 'shadow-sm border-slate-200/80' : 'border-transparent'"
        class="sticky top-0 z-40 w-full border-b bg-white/80 backdrop-blur transition">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-pink-500 text-white shadow-lg shadow-indigo-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18"/><path d="M8 15h4"/></svg>
            </span>
            <span class="font-display text-xl">{{ $siteName }}</span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Home</a>
            <a href="{{ route('templates.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Templates</a>
            <a href="{{ route('designer.blank') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Design from Scratch</a>
            <a href="{{ route('about') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">About</a>
            <a href="{{ route('contact') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Contact</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('cart.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                @if ($cartCount > 0)
                    <span class="absolute -right-1 -top-1 grid min-h-5 min-w-5 place-items-center rounded-full bg-pink-500 px-1 text-[10px] font-bold text-white">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <div x-data="{ openMenu: false }" class="relative">
                    <button @click="openMenu = !openMenu" class="flex items-center gap-2 rounded-full border border-slate-200 px-1 py-1 pr-3 hover:bg-slate-50">
                        <img src="{{ auth()->user()->avatar_url }}" alt="" class="h-8 w-8 rounded-full">
                        <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ \Str::words(auth()->user()->name, 1, '') }}</span>
                    </button>
                    <div x-show="openMenu" @click.outside="openMenu = false" x-transition x-cloak
                        class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/5">
                        <a href="{{ route('account.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-slate-50">Dashboard</a>
                        <a href="{{ route('account.orders.index') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-slate-50">My Orders</a>
                        <a href="{{ route('account.profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-slate-50">Profile</a>
                        @if (auth()->user()->hasAnyRole(['admin', 'super-admin']))
                            <a href="/admin" class="block rounded-xl px-3 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50">Admin Panel</a>
                        @endif
                        <div class="my-1 border-t border-slate-100"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-xl px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">Sign out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:inline">Sign in</a>
                <a href="{{ route('register') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Get started</a>
            @endauth

            <button @click="open = !open" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100 lg:hidden">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition class="border-t border-slate-200/80 bg-white px-4 pb-4 lg:hidden">
        <nav class="flex flex-col gap-1 pt-3">
            <a href="{{ route('home') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Home</a>
            <a href="{{ route('templates.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Templates</a>
            <a href="{{ route('designer.blank') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Design from Scratch</a>
            <a href="{{ route('about') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">About</a>
            <a href="{{ route('contact') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Contact</a>
            @guest
                <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Sign in</a>
            @endguest
        </nav>
    </div>
</header>

@php
    $siteName = \App\Models\Setting::get('site_name', 'CardVirtual');
@endphp
<footer class="mt-24 border-t border-slate-200 bg-slate-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 lg:grid-cols-5">
            <div class="col-span-2">
                <div class="flex items-center gap-2 text-white">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-pink-500 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18"/></svg>
                    </span>
                    <span class="font-display text-xl">{{ $siteName }}</span>
                </div>
                <p class="mt-4 max-w-xs text-sm text-slate-400">Design and order custom cards in minutes. Choose a template, customize, and get a print-ready PDF emailed instantly.</p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ \App\Models\Setting::get('social_facebook', '#') }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 hover:bg-white/5"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11.6 9.9V14.9H8v-3h2.4V9.7c0-2.4 1.4-3.7 3.6-3.7 1 0 2.1.2 2.1.2v2.3h-1.2c-1.2 0-1.5.7-1.5 1.5V12H16l-.4 3h-2.2v7C18.6 21.4 22 17 22 12z"/></svg></a>
                    <a href="{{ \App\Models\Setting::get('social_instagram', '#') }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 hover:bg-white/5"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg></a>
                    <a href="{{ \App\Models\Setting::get('social_twitter', '#') }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 hover:bg-white/5"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 5.8c-.7.3-1.5.5-2.4.6.9-.5 1.5-1.3 1.8-2.3-.8.5-1.7.8-2.7 1A4.2 4.2 0 0 0 11.5 9c0 .3 0 .7.1 1A12 12 0 0 1 3 4.6 4.2 4.2 0 0 0 4.3 10c-.7 0-1.4-.2-2-.5v.1c0 2 1.5 3.7 3.4 4.1l-1.5.1L4 14a4.2 4.2 0 0 0 3.9 2.9A8.4 8.4 0 0 1 2 18.5a12 12 0 0 0 6.4 1.9c7.7 0 12-6.4 12-12v-.5c.8-.6 1.6-1.4 2.2-2.2z"/></svg></a>
                    <a href="{{ \App\Models\Setting::get('social_pinterest', '#') }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/10 hover:bg-white/5"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.5 2 2 6.5 2 12c0 4.2 2.6 7.7 6.2 9.2-.1-.8-.2-2 0-2.9l1.3-5.5s-.3-.7-.3-1.7c0-1.6.9-2.8 2.1-2.8 1 0 1.5.7 1.5 1.6 0 1-.6 2.5-1 3.9-.3 1.2.6 2.1 1.7 2.1 2.1 0 3.7-2.2 3.7-5.4 0-2.8-2-4.8-4.9-4.8-3.4 0-5.3 2.5-5.3 5.1 0 1 .4 2.1.9 2.7l.1.4c-.1.4-.3 1.2-.4 1.4-.1.2-.2.3-.5.2-1.6-.8-2.6-3.2-2.6-5.1 0-4.1 3-7.9 8.6-7.9 4.5 0 8 3.2 8 7.5 0 4.5-2.8 8.1-6.8 8.1-1.3 0-2.6-.7-3-1.5l-.8 3.1c-.3 1.1-1.1 2.6-1.6 3.4A10 10 0 1 0 12 2z"/></svg></a>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white">Shop</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('templates.index') }}" class="hover:text-white">Templates</a></li>
                    <li><a href="{{ route('designer.blank') }}" class="hover:text-white">Custom Design</a></li>
                    @foreach (\App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(4)->get() as $cat)
                        <li><a href="{{ route('templates.index', ['category' => $cat->slug]) }}" class="hover:text-white">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white">Company</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                    <li><a href="#" class="hover:text-white">Privacy</a></li>
                    <li><a href="#" class="hover:text-white">Terms</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white">Newsletter</h4>
                <p class="mt-4 text-sm text-slate-400">Weekly inspiration and exclusive templates.</p>
                <form class="mt-4 flex">
                    <input type="email" placeholder="Email address" class="w-full rounded-l-full border border-r-0 border-white/10 bg-white/5 px-4 py-2 text-sm text-white placeholder:text-slate-500 focus:border-white/30 focus:outline-none">
                    <button type="button" class="rounded-r-full bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100">Join</button>
                </form>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-8 text-xs text-slate-500 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Crafted with care.</p>
            <p class="flex items-center gap-2"><span>{{ \App\Models\Setting::get('site_email') }}</span> · <span>{{ \App\Models\Setting::get('site_phone') }}</span></p>
        </div>
    </div>
</footer>

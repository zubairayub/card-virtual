@props(['template'])
<article class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
    <a href="{{ route('templates.show', $template) }}" class="block">
        <div class="relative aspect-[7/4] overflow-hidden bg-slate-100">
            @if ($template->design_data)
                <div class="absolute inset-0 origin-top-left" style="transform: scale(0.5); width: 200%; height: 200%;">
                    <x-card-preview :design="$template->design_data" />
                </div>
            @endif

            <div class="absolute inset-x-3 top-3 flex justify-between gap-2">
                @if ($template->is_premium)
                    <span class="rounded-full bg-gradient-to-r from-amber-400 to-pink-500 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow">Premium</span>
                @else
                    <span></span>
                @endif
                @if ($template->discount_percentage)
                    <span class="rounded-full bg-emerald-500 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow">-{{ $template->discount_percentage }}%</span>
                @endif
            </div>
        </div>
    </a>
    <div class="p-4">
        <p class="text-[11px] font-semibold uppercase tracking-widest text-indigo-600">{{ $template->category->name ?? '' }}</p>
        <h3 class="mt-1 line-clamp-1 font-display text-lg font-semibold text-slate-900">
            <a href="{{ route('templates.show', $template) }}" class="hover:text-indigo-700">{{ $template->name }}</a>
        </h3>
        <div class="mt-3 flex items-center justify-between">
            <div class="flex items-baseline gap-2">
                <span class="text-lg font-bold text-slate-900">${{ number_format($template->price, 2) }}</span>
                @if ($template->compare_price && $template->compare_price > $template->price)
                    <span class="text-sm text-slate-400 line-through">${{ number_format($template->compare_price, 2) }}</span>
                @endif
            </div>
            <a href="{{ route('designer.customize', $template) }}" class="inline-flex items-center gap-1 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-600">
                Customize
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</article>

@extends('layouts.storefront')

@section('content')
<section class="bg-gradient-to-b from-slate-50 to-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-semibold text-slate-900 sm:text-5xl">All Templates</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Browse our growing library of professionally designed templates. Click any card to start customizing.</p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8">
    <form method="GET" action="{{ route('templates.index') }}" class="mb-8 grid gap-3 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <label class="relative block">
                <span class="absolute inset-y-0 left-4 grid place-items-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search templates..."
                       class="w-full rounded-full border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
            </label>
        </div>
        <div class="lg:col-span-3">
            <select name="price" class="w-full rounded-full border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none">
                <option value="">All prices</option>
                <option value="free" @selected(request('price') === 'free')>Free</option>
                <option value="under-5" @selected(request('price') === 'under-5')>Under $5</option>
                <option value="5-10" @selected(request('price') === '5-10')>$5 - $10</option>
                <option value="over-10" @selected(request('price') === 'over-10')>$10+</option>
            </select>
        </div>
        <div class="lg:col-span-3">
            <select name="sort" class="w-full rounded-full border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                <option value="popular" @selected(request('sort') === 'popular')>Most popular</option>
                <option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option>
                <option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
            </select>
        </div>
        <div class="lg:col-span-1">
            <button type="submit" class="h-full w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-600">Apply</button>
        </div>
        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
    </form>

    <div class="mb-10 flex flex-wrap items-center gap-2">
        <a href="{{ route('templates.index', request()->except(['category', 'page'])) }}"
           class="inline-flex items-center gap-1 rounded-full px-4 py-1.5 text-xs font-semibold transition {{ ! request('category') ? 'bg-slate-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
            All
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('templates.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
               class="inline-flex items-center gap-1 rounded-full px-4 py-1.5 text-xs font-semibold transition {{ request('category') === $category->slug ? 'text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
               @if (request('category') === $category->slug) style="background:{{ $category->color }}" @endif>
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if ($templates->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
            <p class="font-display text-2xl font-semibold text-slate-900">No templates match your filters</p>
            <p class="mt-2 text-sm text-slate-500">Try clearing filters or searching with different keywords.</p>
            <a href="{{ route('templates.index') }}" class="mt-6 inline-flex rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white">Reset filters</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($templates as $template)
                <x-template-card :template="$template" />
            @endforeach
        </div>

        <div class="mt-12">
            {{ $templates->links() }}
        </div>
    @endif
</section>
@endsection

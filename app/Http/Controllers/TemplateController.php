<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        $query = Template::with('category')->where('is_active', true);

        if ($slug = $request->query('category')) {
            $category = Category::where('slug', $slug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($priceFilter = $request->query('price')) {
            if ($priceFilter === 'free') {
                $query->where('price', 0);
            } elseif ($priceFilter === 'under-5') {
                $query->where('price', '<', 5);
            } elseif ($priceFilter === '5-10') {
                $query->whereBetween('price', [5, 10]);
            } elseif ($priceFilter === 'over-10') {
                $query->where('price', '>', 10);
            }
        }

        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'popular' => $query->orderByDesc('downloads_count'),
            default => $query->latest(),
        };

        $templates = $query->paginate(12)->withQueryString();

        return view('templates.index', compact('categories', 'templates'));
    }

    public function show(Template $template)
    {
        $template->increment('views_count');

        $related = Template::with('category')
            ->where('is_active', true)
            ->where('category_id', $template->category_id)
            ->where('id', '!=', $template->id)
            ->take(4)
            ->get();

        return view('templates.show', compact('template', 'related'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Template;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount('activeTemplates as templates_count')
            ->orderBy('sort_order')
            ->get();

        $featured = Template::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $popular = Template::with('category')
            ->where('is_active', true)
            ->orderByDesc('downloads_count')
            ->take(8)
            ->get();

        return view('home', compact('categories', 'featured', 'popular'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}

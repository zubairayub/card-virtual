<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $designs = [
            'wedding' => [
                ['name' => 'Elegant Rose Gold', 'price' => 9.99, 'compare' => 14.99, 'colors' => ['#fff5f7', '#b4869f', '#5c374c'], 'title' => 'Sarah & Michael', 'subtitle' => 'Together with our families', 'date' => 'JUNE 14, 2026'],
                ['name' => 'Minimalist Botanical', 'price' => 7.99, 'compare' => null, 'colors' => ['#f8f7f2', '#7a8b69', '#2f3e2e'], 'title' => 'You are invited', 'subtitle' => 'to the wedding of', 'date' => 'AUGUST 22, 2026'],
                ['name' => 'Royal Navy & Gold', 'price' => 12.99, 'compare' => 18.99, 'colors' => ['#0f172a', '#d4af37', '#f1f5f9'], 'title' => 'Save the Date', 'subtitle' => 'Emma & Daniel', 'date' => 'OCTOBER 05, 2026'],
                ['name' => 'Watercolor Floral', 'price' => 8.99, 'compare' => null, 'colors' => ['#fdf2f8', '#ec4899', '#831843'], 'title' => 'Wedding Invitation', 'subtitle' => 'Join us as we say I do', 'date' => 'MAY 18, 2026'],
            ],
            'birthday' => [
                ['name' => 'Confetti Burst', 'price' => 4.99, 'compare' => 7.99, 'colors' => ['#fef3c7', '#f59e0b', '#7c2d12'], 'title' => 'Happy Birthday!', 'subtitle' => 'Wishing you a magical day', 'date' => 'CHEERS!'],
                ['name' => 'Modern Geometric', 'price' => 5.99, 'compare' => null, 'colors' => ['#1e293b', '#fb923c', '#fef3c7'], 'title' => "It's Your Day", 'subtitle' => 'Make a wish & celebrate', 'date' => 'XOXO'],
                ['name' => 'Pastel Balloons', 'price' => 4.49, 'compare' => 6.99, 'colors' => ['#e0e7ff', '#a78bfa', '#312e81'], 'title' => 'Lets Party', 'subtitle' => 'Birthday celebration ahead', 'date' => 'JOIN US'],
                ['name' => 'Neon 80s Vibes', 'price' => 6.99, 'compare' => null, 'colors' => ['#020617', '#22d3ee', '#f472b6'], 'title' => 'BIRTHDAY BASH', 'subtitle' => 'Retro themed party', 'date' => 'Saturday 8 PM'],
            ],
            'business' => [
                ['name' => 'Corporate Minimal', 'price' => 6.99, 'compare' => null, 'colors' => ['#ffffff', '#0f172a', '#3b82f6'], 'title' => 'John Carter', 'subtitle' => 'Chief Executive Officer', 'date' => 'ACME CORPORATION'],
                ['name' => 'Modern Tech', 'price' => 7.99, 'compare' => 11.99, 'colors' => ['#020617', '#22d3ee', '#f8fafc'], 'title' => 'Innovate Studio', 'subtitle' => 'Design • Code • Launch', 'date' => 'hello@studio.com'],
                ['name' => 'Luxury Black & Gold', 'price' => 9.99, 'compare' => null, 'colors' => ['#0a0a0a', '#d4af37', '#fafafa'], 'title' => 'Premium Co.', 'subtitle' => 'Excellence Delivered', 'date' => 'EST. 2025'],
            ],
            'anniversary' => [
                ['name' => 'Golden Years', 'price' => 8.99, 'compare' => null, 'colors' => ['#fffbeb', '#d97706', '#451a03'], 'title' => '50 Years of Love', 'subtitle' => 'Robert & Margaret', 'date' => 'GOLDEN ANNIVERSARY'],
                ['name' => 'Romantic Roses', 'price' => 6.99, 'compare' => 9.99, 'colors' => ['#fef2f2', '#dc2626', '#7f1d1d'], 'title' => 'Happy Anniversary', 'subtitle' => 'Forever yours', 'date' => 'FIVE YEARS STRONG'],
            ],
            'holiday' => [
                ['name' => 'Christmas Joy', 'price' => 5.49, 'compare' => 7.99, 'colors' => ['#fef2f2', '#16a34a', '#7f1d1d'], 'title' => 'Merry Christmas', 'subtitle' => 'Warmest wishes for the season', 'date' => 'WITH LOVE, THE FAMILY'],
                ['name' => 'New Year Sparkle', 'price' => 4.99, 'compare' => null, 'colors' => ['#0c0a09', '#fbbf24', '#fafaf9'], 'title' => 'Happy New Year', 'subtitle' => 'Cheers to new beginnings', 'date' => '2026'],
                ['name' => 'Eid Mubarak', 'price' => 5.99, 'compare' => null, 'colors' => ['#0c4a6e', '#fbbf24', '#f0f9ff'], 'title' => 'Eid Mubarak', 'subtitle' => 'Wishing you peace & joy', 'date' => 'BLESSED CELEBRATIONS'],
            ],
            'thank-you' => [
                ['name' => 'Simple Gratitude', 'price' => 3.99, 'compare' => null, 'colors' => ['#f5f5f4', '#78716c', '#1c1917'], 'title' => 'Thank You', 'subtitle' => 'Your kindness means a lot', 'date' => 'WITH APPRECIATION'],
                ['name' => 'Floral Thanks', 'price' => 4.49, 'compare' => 6.99, 'colors' => ['#fdf4ff', '#c026d3', '#581c87'], 'title' => 'Thank You', 'subtitle' => 'You made our day brighter', 'date' => 'XO'],
            ],
            'baby-shower' => [
                ['name' => 'Pastel Cloud', 'price' => 5.99, 'compare' => null, 'colors' => ['#eff6ff', '#60a5fa', '#1e3a8a'], 'title' => "It's a Boy", 'subtitle' => 'Baby shower celebration', 'date' => 'SUNDAY 3 PM'],
                ['name' => 'Pink Bunny', 'price' => 5.99, 'compare' => 8.99, 'colors' => ['#fdf2f8', '#f472b6', '#831843'], 'title' => "It's a Girl", 'subtitle' => 'Sprinkled with love', 'date' => 'JOIN THE CELEBRATION'],
            ],
            'graduation' => [
                ['name' => 'Classic Cap & Diploma', 'price' => 6.99, 'compare' => null, 'colors' => ['#1e293b', '#facc15', '#f1f5f9'], 'title' => 'Class of 2026', 'subtitle' => 'Congratulations Graduate', 'date' => 'MAY THE FUTURE BE BRIGHT'],
                ['name' => 'Modern Achievement', 'price' => 7.49, 'compare' => 10.99, 'colors' => ['#312e81', '#fbbf24', '#f8fafc'], 'title' => 'Graduation Party', 'subtitle' => 'Celebrating Sophia', 'date' => 'BACHELOR OF ARTS'],
            ],
        ];

        foreach ($designs as $slug => $items) {
            $category = Category::where('slug', $slug)->first();
            if (! $category) {
                continue;
            }

            foreach ($items as $i => $item) {
                $designData = $this->buildDesignData($item);

                Template::updateOrCreate(
                    ['slug' => Str::slug($item['name']) . '-' . $category->id . '-' . $i],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'description' => 'A beautifully designed ' . $category->name . ' card. Fully customizable text, colors, and layout.',
                        'price' => $item['price'],
                        'compare_price' => $item['compare'] ?? null,
                        'design_data' => $designData,
                        'width' => 1050,
                        'height' => 600,
                        'orientation' => 'landscape',
                        'is_active' => true,
                        'is_featured' => $i === 0,
                        'is_premium' => $item['price'] >= 8,
                        'tags' => [strtolower($category->name), 'modern', 'customizable'],
                        'sort_order' => $i,
                    ]
                );
            }
        }
    }

    private function buildDesignData(array $item): array
    {
        [$bg, $primary, $text] = $item['colors'];

        return [
            'background' => $bg,
            'width' => 1050,
            'height' => 600,
            'objects' => [
                [
                    'id' => 'shape-bg',
                    'type' => 'rect',
                    'left' => 0,
                    'top' => 0,
                    'width' => 1050,
                    'height' => 600,
                    'fill' => $bg,
                    'editable' => false,
                ],
                [
                    'id' => 'accent-line',
                    'type' => 'rect',
                    'left' => 80,
                    'top' => 290,
                    'width' => 100,
                    'height' => 3,
                    'fill' => $primary,
                    'editable' => false,
                ],
                [
                    'id' => 'subtitle',
                    'type' => 'text',
                    'left' => 80,
                    'top' => 230,
                    'width' => 600,
                    'text' => $item['subtitle'],
                    'fontFamily' => 'Inter',
                    'fontSize' => 22,
                    'fontWeight' => '400',
                    'fill' => $text,
                    'textAlign' => 'left',
                    'letterSpacing' => 4,
                    'editable' => true,
                ],
                [
                    'id' => 'title',
                    'type' => 'text',
                    'left' => 80,
                    'top' => 130,
                    'width' => 800,
                    'text' => $item['title'],
                    'fontFamily' => 'Playfair Display',
                    'fontSize' => 72,
                    'fontWeight' => '700',
                    'fill' => $primary,
                    'textAlign' => 'left',
                    'editable' => true,
                ],
                [
                    'id' => 'date',
                    'type' => 'text',
                    'left' => 80,
                    'top' => 320,
                    'width' => 800,
                    'text' => $item['date'],
                    'fontFamily' => 'Inter',
                    'fontSize' => 18,
                    'fontWeight' => '600',
                    'fill' => $text,
                    'textAlign' => 'left',
                    'letterSpacing' => 6,
                    'editable' => true,
                ],
                [
                    'id' => 'badge',
                    'type' => 'circle',
                    'left' => 850,
                    'top' => 100,
                    'radius' => 70,
                    'fill' => $primary,
                    'opacity' => 0.15,
                    'editable' => false,
                ],
                [
                    'id' => 'badge-2',
                    'type' => 'circle',
                    'left' => 920,
                    'top' => 420,
                    'radius' => 110,
                    'fill' => $primary,
                    'opacity' => 0.10,
                    'editable' => false,
                ],
                [
                    'id' => 'footer',
                    'type' => 'text',
                    'left' => 80,
                    'top' => 510,
                    'width' => 800,
                    'text' => 'cardvirtual.com',
                    'fontFamily' => 'Inter',
                    'fontSize' => 14,
                    'fontWeight' => '500',
                    'fill' => $text,
                    'textAlign' => 'left',
                    'letterSpacing' => 2,
                    'opacity' => 0.6,
                    'editable' => true,
                ],
            ],
        ];
    }
}

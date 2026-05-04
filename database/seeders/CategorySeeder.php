<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Wedding',
                'slug' => 'wedding',
                'description' => 'Beautifully crafted wedding invitation cards for your special day.',
                'icon' => 'heart',
                'color' => '#ec4899',
                'sort_order' => 1,
            ],
            [
                'name' => 'Birthday',
                'slug' => 'birthday',
                'description' => 'Fun, colorful birthday cards for friends and family of all ages.',
                'icon' => 'cake',
                'color' => '#f59e0b',
                'sort_order' => 2,
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Professional business cards and corporate invitations.',
                'icon' => 'briefcase',
                'color' => '#0ea5e9',
                'sort_order' => 3,
            ],
            [
                'name' => 'Anniversary',
                'slug' => 'anniversary',
                'description' => 'Celebrate love with elegant anniversary cards.',
                'icon' => 'sparkles',
                'color' => '#a855f7',
                'sort_order' => 4,
            ],
            [
                'name' => 'Holiday',
                'slug' => 'holiday',
                'description' => 'Festive holiday & seasonal greeting cards.',
                'icon' => 'gift',
                'color' => '#10b981',
                'sort_order' => 5,
            ],
            [
                'name' => 'Thank You',
                'slug' => 'thank-you',
                'description' => 'Express gratitude with stylish thank you cards.',
                'icon' => 'hand-thumb-up',
                'color' => '#ef4444',
                'sort_order' => 6,
            ],
            [
                'name' => 'Baby Shower',
                'slug' => 'baby-shower',
                'description' => 'Adorable baby shower and announcement cards.',
                'icon' => 'face-smile',
                'color' => '#06b6d4',
                'sort_order' => 7,
            ],
            [
                'name' => 'Graduation',
                'slug' => 'graduation',
                'description' => 'Celebrate academic achievements with graduation cards.',
                'icon' => 'academic-cap',
                'color' => '#6366f1',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}

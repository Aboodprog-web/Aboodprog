<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'من نحن',
                'slug' => 'about',
                'content' => 'هذه صفحة تعريفية عن منصة AboodProg.',
                'is_published' => true,
            ],
            [
                'title' => 'سياسة الخصوصية',
                'slug' => 'privacy-policy',
                'content' => 'سياسة الخصوصية الخاصة بالمنصة.',
                'is_published' => true,
            ],
            [
                'title' => 'الشروط والأحكام',
                'slug' => 'terms',
                'content' => 'شروط وأحكام استخدام المنصة.',
                'is_published' => true,
            ],
        ];
        foreach ($pages as $page) {
            Page::create($page);
        }
    }
}

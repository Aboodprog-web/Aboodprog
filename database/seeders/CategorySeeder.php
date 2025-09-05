<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Course;
use App\Models\Project;
use App\Models\Post;
use App\Models\Service;
use App\Models\Page;
use App\Models\SocialLink;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'برمجة', 'slug' => 'programming'],
            ['name' => 'تطوير ويب', 'slug' => 'web-development'],
            ['name' => 'ذكاء اصطناعي', 'slug' => 'ai'],
            ['name' => 'إدارة مشاريع', 'slug' => 'project-management'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}

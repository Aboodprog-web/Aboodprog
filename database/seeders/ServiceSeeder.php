<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'تطوير مواقع ويب',
                'slug' => 'web-development',
                'description' => 'خدمة تطوير مواقع ويب احترافية باستخدام أحدث التقنيات.',
                'is_published' => true,
            ],
            [
                'title' => 'تصميم واجهات المستخدم',
                'slug' => 'ui-design',
                'description' => 'تصميم واجهات عصرية وجذابة لتجربة مستخدم مميزة.',
                'is_published' => true,
            ],
            [
                'title' => 'استشارات تقنية',
                'slug' => 'it-consulting',
                'description' => 'تقديم استشارات تقنية متخصصة في البرمجة والتحول الرقمي.',
                'is_published' => true,
            ],
        ];
        foreach ($services as $service) {
            Service::create($service);
        }
    }
}

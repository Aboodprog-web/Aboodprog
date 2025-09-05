<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisitorStat;
use App\Models\Course;
use App\Models\Post;
use App\Models\ContentInteraction;

class ReportController extends Controller
{
    public function index()
    {
        $visitors_count = VisitorStat::count();
        $courses_count = Course::count();
        $posts_count = Post::count();
        // إحصائيات التفاعل مع المحتوى لآخر 30 يوم
        $chart_labels = [];
        $chart_data = [];
        $from = now()->subDays(29);
        $stats = ContentInteraction::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        $dates = collect(range(0,29))->map(fn($i) => now()->subDays(29-$i)->format('Y-m-d'));
        foreach ($dates as $date) {
            $chart_labels[] = $date;
            $chart_data[] = $stats->firstWhere('date', $date)->count ?? 0;
        }
        return view('admin.reports.index', compact('visitors_count', 'courses_count', 'posts_count', 'chart_labels', 'chart_data'));
    }
}

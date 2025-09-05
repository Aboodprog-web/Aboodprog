<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_published', true)->latest()->paginate(12);
            $courses = cache()->remember('courses_page_' . request('page', 1), 600, function() {
                return Course::where('is_published', true)->latest()->paginate(12);
            });
        return view('courses.index', compact('courses'));
    }

    public function show($slug)
    {
        $course = Course::where('slug', $slug)->where('is_published', true)->firstOrFail();
            $course = Course::where('slug', $slug)->where('is_published', true)
                ->with(['points' => function($q){ $q->select('id','course_id','title','description','link'); }])
                ->firstOrFail();
            $points = $course->points()->orderBy('order')->get();
        return view('courses.show', compact('course', 'points'));
    }
}

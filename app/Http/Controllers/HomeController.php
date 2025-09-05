<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Project;
use App\Models\Post;
use App\Models\Service;
use App\Models\SocialLink;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_published', true)->latest()->take(3)->get();
        $projects = Project::where('is_published', true)->latest()->take(3)->get();
        $posts = Post::where('is_published', true)->latest()->take(3)->get();
        $services = Service::where('is_published', true)->get();
        $social = SocialLink::where('is_active', true)->get();
    return view('home', compact('courses', 'projects', 'posts', 'services', 'social'));
    }
}

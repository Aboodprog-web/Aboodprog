<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Project;
use App\Models\Post;
use App\Models\Service;
use App\Models\Contact;
use App\Models\VisitorStat;
use App\Models\ContentInteraction;

class DashboardController extends Controller
{
    public function index()
    {
        $coursesCount = Course::count();
        $projectsCount = Project::count();
        $postsCount = Post::count();
        $servicesCount = Service::count();
        $contactsCount = Contact::where('is_read', false)->count();
        $visitorStats = VisitorStat::orderByDesc('date')->take(30)->get();
        $contentStats = ContentInteraction::orderByDesc('created_at')->take(30)->get();
        return view('admin.dashboard', compact('coursesCount', 'projectsCount', 'postsCount', 'servicesCount', 'contactsCount', 'visitorStats', 'contentStats'));
    }
}

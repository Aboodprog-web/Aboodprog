<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_published', true)->latest()->paginate(12);
            $projects = Project::select('id','title','slug','short_description','image','is_published','project_date')
                ->where('is_published', true)
                ->latest()
                ->paginate(12);
        return view('projects.index', compact('projects'));
    }

    public function show($slug)
    {
            $project = Project::where('slug', $slug)->where('is_published', true)
                ->with(['tags:id,name'])
                ->firstOrFail();
        return view('projects.show', compact('project'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(20);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:projects',
            'description' => 'nullable',
            'short_description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'client' => 'nullable',
            'project_date' => 'nullable|date',
            'project_url' => 'nullable',
            'technologies' => 'nullable',
        ]);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/projects'), $imageName);
            $data['image'] = 'uploads/projects/' . $imageName;
        }
        $project = Project::create($data);
        return redirect()->route('admin.projects.index')->with('success', 'تم إضافة المشروع بنجاح');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:projects,slug,'.$project->id,
            'description' => 'nullable',
            'short_description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'client' => 'nullable',
            'project_date' => 'nullable|date',
            'project_url' => 'nullable',
            'technologies' => 'nullable',
        ]);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/projects'), $imageName);
            $data['image'] = 'uploads/projects/' . $imageName;
        }
        $project->update($data);
        return redirect()->route('admin.projects.index')->with('success', 'تم تحديث المشروع بنجاح');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'تم حذف المشروع بنجاح');
    }
}

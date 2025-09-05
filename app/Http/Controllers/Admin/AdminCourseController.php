<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursePoint;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(20);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:courses',
            'short_description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'content' => 'nullable',
            'external_url' => 'nullable',
            'price' => 'nullable|numeric',
            'discount_price' => 'nullable|numeric',
            'duration' => 'nullable',
            'level' => 'nullable',
        ]);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/courses'), $imageName);
            $data['image'] = 'uploads/courses/' . $imageName;
        }
        $course = Course::create($data);
        return redirect()->route('admin.courses.index')->with('success', 'تم إضافة الكورس بنجاح');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:courses,slug,'.$course->id,
            'short_description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'content' => 'nullable',
            'external_url' => 'nullable',
            'price' => 'nullable|numeric',
            'discount_price' => 'nullable|numeric',
            'duration' => 'nullable',
            'level' => 'nullable',
        ]);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/courses'), $imageName);
            $data['image'] = 'uploads/courses/' . $imageName;
        }
        $course->update($data);
        return redirect()->route('admin.courses.index')->with('success', 'تم تحديث الكورس بنجاح');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'تم حذف الكورس بنجاح');
    }
}

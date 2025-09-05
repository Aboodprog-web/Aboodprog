<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursePoint;
use Illuminate\Http\Request;

class AdminCoursePointController extends Controller
{
    public function showPoints(Course $course)
    {
        $course->load('points');
        return view('admin.courses.points', compact('course'));
    }
    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'point' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
        ]);
        $course->points()->create([
            'title' => $data['point'],
            'description' => $data['description'] ?? null,
            'link' => $data['link'] ?? null,
        ]);
        return back()->with('success', 'تمت إضافة النقطة بنجاح');
    }

    public function update(Request $request, Course $course, CoursePoint $point)
    {
        $data = $request->validate([
            'point' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
        ]);
        $point->update([
            'title' => $data['point'],
            'description' => $data['description'] ?? null,
            'link' => $data['link'] ?? null,
        ]);
        return back()->with('success', 'تم تحديث النقطة بنجاح');
    }

    public function destroy(Course $course, CoursePoint $point)
    {
        $point->delete();
        return back()->with('success', 'تم حذف النقطة بنجاح');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class AdminPageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:pages',
            'content' => 'required',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
        ]);
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        Page::create($data);
        return redirect()->route('admin.pages.index')->with('success', 'تم إضافة الصفحة بنجاح');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:pages,slug,'.$page->id,
            'content' => 'required',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
        ]);
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $page->update($data);
        return redirect()->route('admin.pages.index')->with('success', 'تم تحديث الصفحة بنجاح');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'تم حذف الصفحة بنجاح');
    }
}

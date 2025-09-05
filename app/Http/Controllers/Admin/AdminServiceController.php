<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->paginate(20);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:services',
            'description' => 'nullable',
            'short_description' => 'nullable',
            'icon' => 'nullable',
            'order' => 'nullable|integer',
        ]);
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'تم إضافة الخدمة بنجاح');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:services,slug,'.$service->id,
            'description' => 'nullable',
            'short_description' => 'nullable',
            'icon' => 'nullable',
            'order' => 'nullable|integer',
        ]);
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'تم تحديث الخدمة بنجاح');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'تم حذف الخدمة بنجاح');
    }
}

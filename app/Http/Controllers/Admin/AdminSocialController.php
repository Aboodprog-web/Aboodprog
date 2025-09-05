<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class AdminSocialController extends Controller
{
    public function index()
    {
        $social_links = SocialLink::orderBy('order')->paginate(20);
        return view('admin.social_links.index', compact('social_links'));
    }

    public function create()
    {
        return view('admin.social_links.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'platform' => 'required',
            'url' => 'required|url',
            'icon_class' => 'nullable',
            'order' => 'nullable|integer',
        ]);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        SocialLink::create($data);
        return redirect()->route('admin.social_links.index')->with('success', 'تمت إضافة الرابط بنجاح');
    }

    public function edit(SocialLink $social_link)
    {
        return view('admin.social_links.edit', compact('social_link'));
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $data = $request->validate([
            'platform' => 'required',
            'url' => 'required|url',
            'icon_class' => 'nullable',
            'order' => 'nullable|integer',
        ]);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $socialLink->update($data);
        return redirect()->route('admin.social_links.index')->with('success', 'تم تحديث الرابط بنجاح');
    }

    public function destroy(SocialLink $socialLink)
    {
        $socialLink->delete();
        return redirect()->route('admin.social_links.index')->with('success', 'تم حذف الرابط بنجاح');
    }
}

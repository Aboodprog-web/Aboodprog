<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(20);
        return view('admin/posts/index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin/posts/create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:posts',
            'content' => 'required',
            'excerpt' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
        ]);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $data['views'] = 0;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/posts'), $imageName);
            $data['image'] = 'uploads/posts/' . $imageName;
        }
        $data['user_id'] = auth()->id();
        $post = Post::create($data);
        // tags
        $post->tags()->sync($request->input('tags', []));
        return redirect()->route('admin.posts.index')->with('success', 'تم إضافة المقال بنجاح');
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin/posts/edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:posts,slug,'.$post->id,
            'content' => 'required',
            'excerpt' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
        ]);
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/posts'), $imageName);
            $data['image'] = 'uploads/posts/' . $imageName;
        }
        $post->update($data);
        // tags
        $post->tags()->sync($request->input('tags', []));
        return redirect()->route('admin.posts.index')->with('success', 'تم تحديث المقال بنجاح');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'تم حذف المقال بنجاح');
    }
}

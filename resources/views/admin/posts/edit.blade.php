@extends('layouts.admin')

@section('title', 'تعديل المقال')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تعديل المقال</h2>
    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $post->title }}" required>
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $post->slug }}" required>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">التصنيف</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">اختر تصنيفاً</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">المحتوى</label>
            <textarea name="content" id="content" class="form-control">{{ $post->content }}</textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة المقال</label>
            <input type="file" name="image" id="image" class="form-control">
            @if($post->image)
                <img src="/{{ $post->image }}" alt="صورة المقال" style="max-width:120px;max-height:80px;margin-top:8px;">
            @endif
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input" {{ $post->is_published ? 'checked' : '' }}>
            <label for="is_published" class="form-check-label">منشور</label>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

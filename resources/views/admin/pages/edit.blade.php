@extends('layouts.admin')

@section('title', 'تعديل الصفحة')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تعديل الصفحة</h2>
    <form action="{{ route('admin.pages.update', $page) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $page->title }}" required>
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $page->slug }}" required>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">المحتوى</label>
            <textarea name="content" id="content" class="form-control">{{ $page->content }}</textarea>
        </div>
        <div class="mb-3">
            <label for="meta_title" class="form-label">عنوان الميتا (Meta Title)</label>
            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ $page->meta_title }}">
        </div>
        <div class="mb-3">
            <label for="meta_description" class="form-label">وصف الميتا (Meta Description)</label>
            <textarea name="meta_description" id="meta_description" class="form-control">{{ $page->meta_description }}</textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input" {{ $page->is_published ? 'checked' : '' }}>
            <label for="is_published" class="form-check-label">منشورة</label>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

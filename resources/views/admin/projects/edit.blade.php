@extends('layouts.admin')

@section('title', 'تعديل المشروع')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تعديل المشروع</h2>
    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $project->title }}" required>
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $project->slug }}" required>
        </div>
        <div class="mb-3">
            <label for="project_date" class="form-label">تاريخ المشروع</label>
            <input type="date" name="project_date" id="project_date" class="form-control" value="{{ $project->project_date }}">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">الوصف التفصيلي</label>
            <textarea name="description" id="description" class="form-control">{{ $project->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="short_description" class="form-label">وصف مختصر</label>
            <textarea name="short_description" id="short_description" class="form-control">{{ $project->short_description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="technologies" class="form-label">التقنيات المستخدمة</label>
            <input type="text" name="technologies" id="technologies" class="form-control" value="{{ $project->technologies }}" placeholder="مثال: Laravel, Vue.js, MySQL">
        </div>
        <div class="mb-3">
            <label for="client" class="form-label">العميل</label>
            <input type="text" name="client" id="client" class="form-control" value="{{ $project->client }}">
        </div>
        <div class="mb-3">
            <label for="url" class="form-label">رابط المشروع</label>
            <input type="text" name="url" id="url" class="form-control" value="{{ $project->url }}">
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة المشروع</label>
            <input type="file" name="image" id="image" class="form-control">
            @if($project->image)
                <img src="/{{ $project->image }}" alt="صورة المشروع" style="max-width:120px;max-height:80px;margin-top:8px;">
            @endif
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input" {{ $project->is_published ? 'checked' : '' }}>
            <label for="is_published" class="form-check-label">منشور</label>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

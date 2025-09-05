@extends('layouts.admin')

@section('title', 'إضافة مشروع جديد')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إضافة مشروع جديد</h2>
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="project_date" class="form-label">تاريخ المشروع</label>
            <input type="date" name="project_date" id="project_date" class="form-control">
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">الوصف التفصيلي</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="short_description" class="form-label">وصف مختصر</label>
            <textarea name="short_description" id="short_description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="technologies" class="form-label">التقنيات المستخدمة</label>
            <input type="text" name="technologies" id="technologies" class="form-control" placeholder="مثال: Laravel, Vue.js, MySQL">
        </div>
        <div class="mb-3">
            <label for="client" class="form-label">العميل</label>
            <input type="text" name="client" id="client" class="form-control">
        </div>
        <div class="mb-3">
            <label for="url" class="form-label">رابط المشروع</label>
            <input type="text" name="url" id="url" class="form-control">
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة المشروع</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input">
            <label for="is_active" class="form-check-label">نشط</label>
        </div>
        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

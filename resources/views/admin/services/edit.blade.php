@extends('layouts.admin')

@section('title', 'تعديل الخدمة')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تعديل الخدمة</h2>
    <form action="{{ route('admin.services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $service->title }}" required>
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $service->slug }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">الوصف</label>
            <textarea name="description" id="description" class="form-control">{{ $service->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">السعر</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ $service->price }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input" {{ $service->is_active ? 'checked' : '' }}>
            <label for="is_published" class="form-check-label">نشطة</label>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

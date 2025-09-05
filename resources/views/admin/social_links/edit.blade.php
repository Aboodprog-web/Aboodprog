@extends('layouts.admin')

@section('title', 'تعديل الرابط الاجتماعي')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تعديل الرابط الاجتماعي</h2>
    <form action="{{ route('admin.social_links.update', $social_link) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">الاسم</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $social_link->name }}" required>
        </div>
        <div class="mb-3">
            <label for="url" class="form-label">الرابط</label>
            <input type="text" name="url" id="url" class="form-control" value="{{ $social_link->url }}" required>
        </div>
        <div class="mb-3">
            <label for="icon" class="form-label">الأيقونة (FontAwesome class)</label>
            <input type="text" name="icon" id="icon" class="form-control" value="{{ $social_link->icon }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" {{ $social_link->is_active ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">نشط</label>
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.social_links.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'إضافة رابط اجتماعي جديد')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إضافة رابط اجتماعي جديد</h2>
    <form action="{{ route('admin.social_links.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">الاسم</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="url" class="form-label">الرابط</label>
            <input type="text" name="url" id="url" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="icon" class="form-label">الأيقونة (FontAwesome class)</label>
            <input type="text" name="icon" id="icon" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input">
            <label for="is_active" class="form-check-label">نشط</label>
        </div>
        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('admin.social_links.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

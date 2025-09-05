@extends('layouts.admin')

@section('title', 'إضافة كورس جديد')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إضافة كورس جديد</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="short_description" class="form-label">وصف مختصر</label>
            <textarea name="short_description" id="short_description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">السعر</label>
            <input type="number" name="price" id="price" class="form-control">
        </div>
        <div class="mb-3">
            <label for="discount_price" class="form-label">سعر الخصم</label>
            <input type="number" name="discount_price" id="discount_price" class="form-control">
        </div>
        <div class="mb-3">
            <label for="duration" class="form-label">المدة</label>
            <input type="text" name="duration" id="duration" class="form-control">
        </div>
        <div class="mb-3">
            <label for="level" class="form-label">المستوى</label>
            <input type="text" name="level" id="level" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input">
            <label for="is_featured" class="form-check-label">مميز</label>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input">
            <label for="is_published" class="form-check-label">منشور</label>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة الكورس</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">المحتوى التفصيلي</label>
            <textarea name="content" id="content" class="form-control" rows="6"></textarea>
        </div>
        <div class="mb-3">
            <label for="external_url" class="form-label">رابط خارجي للكورس (اختياري)</label>
            <input type="url" name="external_url" id="external_url" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'تعديل الكورس')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تعديل الكورس</h2>
    <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $course->title }}" required>
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">المعرف (slug)</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $course->slug }}" required>
        </div>
        <div class="mb-3">
            <label for="short_description" class="form-label">وصف مختصر</label>
            <textarea name="short_description" id="short_description" class="form-control">{{ $course->short_description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">السعر</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ $course->price }}">
        </div>
        <div class="mb-3">
            <label for="discount_price" class="form-label">سعر الخصم</label>
            <input type="number" name="discount_price" id="discount_price" class="form-control" value="{{ $course->discount_price }}">
        </div>
        <div class="mb-3">
            <label for="duration" class="form-label">المدة</label>
            <input type="text" name="duration" id="duration" class="form-control" value="{{ $course->duration }}">
        </div>
        <div class="mb-3">
            <label for="level" class="form-label">المستوى</label>
            <input type="text" name="level" id="level" class="form-control" value="{{ $course->level }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" {{ $course->is_featured ? 'checked' : '' }}>
            <label for="is_featured" class="form-check-label">مميز</label>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input" {{ $course->is_published ? 'checked' : '' }}>
            <label for="is_published" class="form-check-label">منشور</label>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة الكورس</label>
            <input type="file" name="image" id="image" class="form-control">
            @if($course->image)
                <img src="/{{ $course->image }}" alt="صورة الكورس" style="max-width:120px;max-height:80px;margin-top:8px;">
            @endif
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">المحتوى التفصيلي</label>
            <textarea name="content" id="content" class="form-control" rows="6">{{ $course->content }}</textarea>
        </div>
        <div class="mb-3">
            <label for="external_url" class="form-label">رابط خارجي للكورس (اختياري)</label>
            <input type="url" name="external_url" id="external_url" class="form-control" value="{{ $course->external_url }}">
        </div>
        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>

    <hr>
    <h4 class="mt-4">نقاط الكورس</h4>
    <form action="{{ route('admin.courses.points.store', $course) }}" method="POST" class="row g-2 mb-3">
        @csrf
        <div class="col-md-4">
            <input type="text" name="point" class="form-control" placeholder="النقطة الرئيسية (إجباري)" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="description" class="form-control" placeholder="وصف النقطة (اختياري)">
        </div>
        <div class="col-md-3">
            <input type="url" name="link" class="form-control" placeholder="رابط (اختياري)">
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100">إضافة</button>
        </div>
    </form>
    <ul class="list-group mb-4">
        @foreach($course->points as $point)
            <li class="list-group-item">
                <form action="{{ route('admin.points.update', $point) }}" method="POST" class="row g-2 align-items-center">
                    @csrf
                    @method('PUT')
                    <div class="col-md-3">
                        <input type="text" name="point" value="{{ $point->title }}" class="form-control" required placeholder="النقطة الرئيسية">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="description" value="{{ $point->description }}" class="form-control" placeholder="وصف النقطة (اختياري)">
                    </div>
                    <div class="col-md-3">
                        <input type="url" name="link" value="{{ $point->link }}" class="form-control" placeholder="رابط (اختياري)">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-sm btn-success w-100">حفظ</button>
                    </div>
                </form>
                <form action="{{ route('admin.points.destroy', $point) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف النقطة؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger mt-2">حذف</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
@endsection

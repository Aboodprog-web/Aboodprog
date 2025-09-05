@extends('layouts.admin')
@section('title', 'إدارة نقاط الكورس')
@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة نقاط الكورس: {{ $course->title }}</h2>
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
                <form action="{{ route('admin.courses.points.update', [$course, $point]) }}" method="POST" class="row g-2 align-items-center">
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
                <form action="{{ route('admin.courses.points.destroy', [$course, $point]) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف النقطة؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger mt-2">حذف</button>
                </form>
            </li>
        @endforeach
    </ul>
    <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-secondary">عودة للكورس</a>
</div>
@endsection

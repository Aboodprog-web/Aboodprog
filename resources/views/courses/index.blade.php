@section('meta_description', 'تصفح جميع الكورسات التعليمية المتاحة على منصة AboodProg في البرمجة والتطوير.')
@section('meta_keywords', 'كورسات, تعليم, برمجة, تطوير, AboodProg')
@extends('layouts.app')
@section('title','الكورسات')
@section('content')
<div class="container fade-in">
    <h1 class="section-title">الكورسات المتاحة</h1>
    <div class="cards-grid">
        @foreach($courses as $course)
            <div class="card">
                <img src="{{ $course->image ?? '/images/course-default.png' }}" alt="{{ $course->title }}" class="card-img">
                <div class="card-body">
                    <h3 style="text-align:center;"><a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a></h3>
                    <p style="text-align:center;">{{ $course->short_description }}</p>
                    <div style="margin-top:0.5rem;">
                        <span style="color:#4f8cff;font-weight:bold;">{{ $course->price ? number_format($course->price) . ' ر.س' : 'مجاني' }}</span>
                        @if($course->discount_price)
                            <span style="color:#e74c3c;text-decoration:line-through;margin-right:8px;">{{ number_format($course->discount_price) }} ر.س</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div style="margin-top:2rem;">{{ $courses->links() }}</div>
</div>
@endsection

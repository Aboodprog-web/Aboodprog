@extends('layouts.app')
@section('title', $course->title)
@section('content')
<div class="container fade-in">
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:2rem 1.5rem;margin:2rem auto;max-width:900px;">
        <div style="display:flex;flex-wrap:wrap;gap:2rem;align-items:center;">
            <img src="{{ $course->image ?? '/images/course-default.png' }}" alt="{{ $course->title }}" style="width:220px;max-width:100%;border-radius:10px;box-shadow:0 2px 8px #0001;">
            <div style="flex:1;min-width:220px;">
                <h1 style="color:#4f8cff;font-size:2rem;font-weight:bold;">{{ $course->title }}</h1>
                <p style="color:#444;font-size:1.1rem;">{{ $course->short_description }}</p>
                <div style="margin:1rem 0;">
                    <span style="color:#4f8cff;font-weight:bold;">{{ $course->price ? number_format($course->price) . ' ر.س' : 'مجاني' }}</span>
                    @if($course->discount_price)
                        <span style="color:#e74c3c;text-decoration:line-through;margin-right:8px;">{{ number_format($course->discount_price) }} ر.س</span>
                    @endif
                </div>
                @if($course->external_url)
                    <a href="{{ $course->external_url }}" target="_blank" style="color:#fff;background:#4f8cff;padding:0.5rem 1.2rem;border-radius:6px;text-decoration:none;transition:background 0.2s;">رابط خارجي <i class="fa fa-external-link"></i></a>
                @endif
            </div>
        </div>
        <div style="margin-top:2rem;">
            <h2 style="color:#4f8cff;font-size:1.2rem;">محتوى الكورس</h2>
            <div style="color:#333;line-height:2;">{!! nl2br(e($course->content)) !!}</div>
        </div>
        @if($points->count())
        <div style="margin-top:2rem;">
            <h2 style="color:#4f8cff;font-size:1.2rem;">نقاط الشرح</h2>
            <ol style="padding-right:1.5rem;">
                @foreach($points as $point)
                    <li style="margin-bottom:1rem;">
                        <b>{{ $point->title }}</b>
                        <div style="color:#555;">{{ $point->description }}</div>
                        @if($point->link)
                            <div><a href="{{ $point->link }}" target="_blank" style="color:#4f8cff;">رابط إضافي</a></div>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
        @endif
    </div>
</div>
@endsection

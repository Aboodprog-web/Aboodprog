@extends('layouts.app')
@section('title', $project->title)
@section('content')
<div class="container fade-in">
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:2rem 1.5rem;margin:2rem auto;max-width:900px;">
        <div style="display:flex;flex-wrap:wrap;gap:2rem;align-items:center;">
            <img src="{{ $project->image ?? '/images/project-default.png' }}" alt="{{ $project->title }}" style="width:220px;max-width:100%;border-radius:10px;box-shadow:0 2px 8px #0001;">
            <div style="flex:1;min-width:220px;">
                <h1 style="color:#4f8cff;font-size:2rem;font-weight:bold;">{{ $project->title }}</h1>
                <p style="color:#444;font-size:1.1rem;">{{ $project->short_description }}</p>
                <div style="margin:1rem 0;">
                    <span style="color:#4f8cff;font-weight:bold;">العميل: {{ $project->client }}</span>
                    <span style="color:#888;margin-right:10px;">بتاريخ: {{ $project->project_date }}</span>
                </div>
                @if($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" style="color:#fff;background:#4f8cff;padding:0.5rem 1.2rem;border-radius:6px;text-decoration:none;transition:background 0.2s;">رابط المشروع <i class="fa fa-external-link"></i></a>
                @endif
            </div>
        </div>
        <div style="margin-top:2rem;">
            <h2 style="color:#4f8cff;font-size:1.2rem;">وصف المشروع</h2>
            <div style="color:#333;line-height:2;">{!! nl2br(e($project->description)) !!}</div>
        </div>
        @if($project->technologies)
        <div style="margin-top:2rem;">
            <h2 style="color:#4f8cff;font-size:1.2rem;">التقنيات المستخدمة</h2>
            <div style="color:#555;">{{ $project->technologies }}</div>
        </div>
        @endif
    </div>
</div>
@endsection

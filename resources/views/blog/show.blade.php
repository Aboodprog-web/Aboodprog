@extends('layouts.app')
@section('title', $post->title)
@section('content')
<div class="container fade-in">
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:2rem 1.5rem;margin:2rem auto;max-width:900px;">
        <h1 style="color:#4f8cff;font-size:2rem;font-weight:bold;">{{ $post->title }}</h1>
        <div style="color:#888;font-size:0.95rem;margin-bottom:1rem;">نشر بتاريخ {{ $post->published_at ? $post->published_at->format('Y-m-d') : '' }}</div>
        <div style="color:#333;line-height:2;">{!! nl2br(e($post->content)) !!}</div>
        @if($post->tags->count())
        <div style="margin-top:1.5rem;">
            <b>الوسوم:</b>
            @foreach($post->tags as $tag)
                <span style="background:#eaf1fb;color:#4f8cff;padding:0.2rem 0.7rem;border-radius:8px;margin-left:0.5rem;font-size:0.95rem;">{{ $tag->name }}</span>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

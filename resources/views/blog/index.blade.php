@section('meta_description', 'اقرأ أحدث المقالات التقنية والتعليمية على منصة AboodProg.')
@section('meta_keywords', 'مقالات, تقنية, تعليم, تطوير, AboodProg')
@extends('layouts.app')
@section('title','المقالات')
@section('content')
<div class="container fade-in">
    <h1 class="section-title">المقالات</h1>
    <form method="get" action="" style="margin-bottom:1.5rem;max-width:400px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث في المقالات..." style="width:80%;padding:0.5rem;border-radius:6px;border:1px solid #ddd;">
        <button type="submit" style="background:#4f8cff;color:#fff;border:none;padding:0.5rem 1.2rem;border-radius:6px;">بحث</button>
    </form>
    <div class="cards-grid">
        @foreach($posts as $post)
            <div class="card">
                <img src="{{ $post->image ?? '/images/blog-default.png' }}" alt="{{ $post->title }}" class="card-img">
                <div class="card-body">
                    <h3 style="text-align:center;"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                    <p style="text-align:center;">{{ $post->excerpt }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <div style="margin-top:2rem;">{{ $posts->links() }}</div>
</div>
@endsection

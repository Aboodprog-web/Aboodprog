@section('meta_description', 'AboodProg منصة تعليمية وخدماتية تقدم كورسات، مشاريع، مقالات، وخدمات برمجية واحترافية.')
@section('meta_keywords', 'AboodProg, كورسات, مشاريع, خدمات, مقالات, تعليم, تطوير')
@extends('layouts.app')
@section('title','الرئيسية')
@section('content')
<div class="container">
    <section style="text-align:center;margin-bottom:2rem;">
        <h1 style="font-size:2.2rem;color:#4f8cff;font-weight:bold;">مرحباً بك في منصة AboodProg</h1>
        <p style="color:#555;font-size:1.1rem;max-width:500px;margin:auto;">منصة تعليمية وخدماتية متكاملة لعرض الكورسات، المشاريع، المقالات، والخدمات باحترافية ومرونة.</p>
    </section>
    <section style="margin-bottom:2.5rem;">
        <h2 class="section-title">أحدث الكورسات</h2>
        <div class="cards-grid">
            @foreach($courses as $course)
                <div class="card">
                    <img src="{{ $course->image ?? '/images/course-default.png' }}" alt="{{ $course->title }}" class="card-img">
                    <div class="card-body">
                        <h3><a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a></h3>
                        <p>{{ $course->short_description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <section style="margin-bottom:2.5rem;">
        <h2 class="section-title">أحدث المشاريع</h2>
        <div class="cards-grid">
            @foreach($projects as $project)
                <div class="card">
                    <img src="{{ $project->image ?? '/images/project-default.png' }}" alt="{{ $project->title }}" class="card-img">
                    <div class="card-body">
                        <h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                        <p>{{ $project->short_description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <section style="margin-bottom:2.5rem;">
        <h2 class="section-title">أحدث المقالات</h2>
        <div class="cards-grid">
            @foreach($posts as $post)
                <div class="card">
                    <img src="{{ $post->image ?? '/images/blog-default.png' }}" alt="{{ $post->title }}" class="card-img">
                    <div class="card-body">
                        <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                        <p>{{ $post->excerpt }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <section>
        <h2 class="section-title">الخدمات</h2>
        <div class="cards-grid">
            @foreach($services as $service)
                <div class="card">
                    <div class="card-body">
                        <h3>{{ $service->title }}</h3>
                        <p>{{ $service->short_description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

@section('meta_description', 'استعرض مشاريع AboodProg المنفذة في مجالات البرمجة والتصميم والتطوير.')
@section('meta_keywords', 'مشاريع, برمجة, تصميم, تطوير, AboodProg')
@extends('layouts.app')
@section('title','المشاريع')
@section('content')
<div class="container fade-in">
    <h1 class="section-title">المشاريع المنفذة</h1>
    <div class="cards-grid">
        @foreach($projects as $project)
            <div class="card">
                <img src="{{ $project->image ?? '/images/project-default.png' }}" alt="{{ $project->title }}" class="card-img">
                <div class="card-body">
                    <h3 style="text-align:center;"><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                    <p style="text-align:center;">{{ $project->short_description }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <div style="margin-top:2rem;">{{ $projects->links() }}</div>
</div>
@endsection

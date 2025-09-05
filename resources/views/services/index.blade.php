@section('meta_description', 'خدمات احترافية في البرمجة والتصميم يقدمها فريق AboodProg.')
@section('meta_keywords', 'خدمات, برمجة, تصميم, تطوير, AboodProg')
@extends('layouts.app')
@section('title','الخدمات')
@section('content')
<div class="container fade-in">
    <h1 class="section-title">الخدمات المقدمة</h1>
    <div class="cards-grid">
        @foreach($services as $service)
            <div class="card">
                <div class="card-body">
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->short_description }}</p>
                    <div style="color:#4f8cff;font-size:1.2rem;margin-top:0.5rem;"><i class="{{ $service->icon }}"></i></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

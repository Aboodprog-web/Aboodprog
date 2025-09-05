@extends('layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description)
@section('content')
<div class="container py-5">
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:2rem 1.5rem;margin:2rem auto;max-width:900px;">
        <h1 style="color:#4f8cff;font-size:2rem;font-weight:bold;">{{ $page->title }}</h1>
    <div style="color:#333;line-height:2;">{!! $page->content !!}</div>
    </div>
</div>
@endsection

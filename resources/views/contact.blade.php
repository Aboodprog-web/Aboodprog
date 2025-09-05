@extends('layouts.app')
@section('title','تواصل معنا')
@section('content')
<div class="container fade-in">
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:2rem 1.5rem;margin:2rem auto;max-width:600px;">
        <h1 style="color:#4f8cff;font-size:2rem;font-weight:bold;">تواصل معنا</h1>
        @if(session('success'))
            <div style="background:#eaf1fb;color:#4f8cff;padding:0.7rem 1rem;border-radius:8px;margin-bottom:1rem;">{{ session('success') }}</div>
        @endif
        <form method="post" action="{{ route('contact.send') }}">
            @csrf
            <div style="margin-bottom:1rem;">
                <input type="text" name="name" placeholder="الاسم" value="{{ old('name') }}" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ddd;">
            </div>
            <div style="margin-bottom:1rem;">
                <input type="email" name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ddd;">
            </div>
            <div style="margin-bottom:1rem;">
                <input type="text" name="subject" placeholder="الموضوع (اختياري)" value="{{ old('subject') }}" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ddd;">
            </div>
            <div style="margin-bottom:1rem;">
                <textarea name="message" placeholder="رسالتك" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ddd;min-height:100px;">{{ old('message') }}</textarea>
            </div>
            <button type="submit" style="background:#4f8cff;color:#fff;border:none;padding:0.7rem 2rem;border-radius:6px;font-size:1.1rem;transition:background 0.2s;">إرسال</button>
        </form>
    </div>
</div>
@endsection

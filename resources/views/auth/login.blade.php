
@extends('layouts.guest')
@section('title','تسجيل الدخول')
@section('content')
<style>
    .hide-login-header-footer #header, .hide-login-header-footer footer { display: none !important; }
</style>
<script>document.body.classList.add('hide-login-header-footer');</script>
<div class="container fade-in">
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:2rem 1.5rem;margin:2rem auto;max-width:400px;">
        <h1 style="color:#4f8cff;font-size:2rem;font-weight:bold;">تسجيل الدخول</h1>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div style="margin-bottom:1rem;">
                <input type="email" name="email" placeholder="البريد الإلكتروني" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ddd;">
            </div>
            <div style="margin-bottom:1rem;">
                <input type="password" name="password" placeholder="كلمة المرور" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ddd;">
            </div>
            <button type="submit" style="background:#4f8cff;color:#fff;border:none;padding:0.7rem 2rem;border-radius:6px;font-size:1.1rem;transition:background 0.2s;">دخول</button>
        </form>
        <div style="margin-top:1rem;text-align:center;">
            <a href="{{ route('password.request') }}" style="color:#4f8cff;text-decoration:underline;font-size:0.98rem;">نسيت كلمة المرور؟</a>
        </div>
        @if($errors->any())
            <div style="background:#eaf1fb;color:#e74c3c;padding:0.7rem 1rem;border-radius:8px;margin-top:1rem;">{{ $errors->first() }}</div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.guest')
@section('title', 'استعادة كلمة المرور')
@section('content')
<style>.hide-login-header-footer #header, .hide-login-header-footer footer { display: none !important; }</style>
<script>document.body.classList.add('hide-login-header-footer');</script>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">استعادة كلمة المرور</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">إرسال رابط الاستعادة</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

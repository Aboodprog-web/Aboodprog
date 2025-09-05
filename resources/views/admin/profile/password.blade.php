@extends('layouts.admin')

@section('title', 'تغيير كلمة المرور')

@section('content')
<div class="container mt-4">
    <h3>تغيير كلمة المرور</h3>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.profile.updatePassword') }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="current_password" class="form-label">كلمة المرور الحالية</label>
            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password">
            @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور الجديدة</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور الجديدة</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
        </div>
        <button type="submit" class="btn btn-primary">تغيير كلمة المرور</button>
        <a href="{{ route('admin.profile.edit') }}" class="btn btn-link">العودة للملف الشخصي</a>
    </form>
</div>
@endsection

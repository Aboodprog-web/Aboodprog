@extends('layouts.admin')
@section('title', 'عرض الرسالة')
@section('content')
<div class="container py-4">
    <h2 class="mb-4">تفاصيل الرسالة</h2>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $message->name }}</h5>
            <p><b>البريد:</b> {{ $message->email }}</p>
            <p><b>الجوال:</b> {{ $message->phone }}</p>
            <p><b>الرسالة:</b><br>{{ $message->message }}</p>
            <p><b>تاريخ الإرسال:</b> {{ $message->created_at->format('Y-m-d H:i') }}</p>
        </div>
    </div>
    <form action="{{ route('admin.contact_messages.reply', $message) }}" method="POST" class="mb-3">
        @csrf
        <div class="mb-3">
            <label for="reply" class="form-label">الرد على الرسالة</label>
            <textarea name="reply" id="reply" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">إرسال الرد</button>
        <a href="{{ route('admin.contact_messages.index') }}" class="btn btn-secondary">عودة للرسائل</a>
    </form>
</div>
@endsection

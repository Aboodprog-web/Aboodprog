@extends('layouts.admin')
@section('title', 'رسائل التواصل')
@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة رسائل التواصل</h2>
    <form method="GET" class="mb-3 row g-2">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو البريد..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">بحث</button>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد</th>
                    <th>الجوال</th>
                    <th>الرسالة</th>
                    <th>تاريخ الإرسال</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                <tr>
                    <td>{{ $message->id }}</td>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ $message->phone }}</td>
                    <td>{{ Str::limit($message->message, 40) }}</td>
                    <td>{{ $message->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.contact_messages.show', $message) }}" class="btn btn-sm btn-info">عرض</a>
                        <form action="{{ route('admin.contact_messages.destroy', $message) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد رسائل حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $messages->links() }}
    </div>
</div>
@endsection

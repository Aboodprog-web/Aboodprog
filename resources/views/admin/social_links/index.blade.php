@extends('layouts.admin')

@section('title', 'إدارة الروابط الاجتماعية')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة الروابط الاجتماعية</h2>
    <a href="{{ route('admin.social_links.create') }}" class="btn btn-primary mb-3">إضافة رابط جديد</a>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الرابط</th>
                    <th>الأيقونة</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($social_links as $link)
                <tr>
                    <td>{{ $link->id }}</td>
                    <td>{{ $link->name }}</td>
                    <td><a href="{{ $link->url }}" target="_blank">{{ $link->url }}</a></td>
                    <td><i class="{{ $link->icon }}"></i></td>
                    <td>
                        @if($link->is_active)
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-secondary">غير نشط</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.social_links.edit', $link) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('admin.social_links.destroy', $link) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد روابط حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $social_links->links() }}
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'إدارة الصفحات')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة الصفحات</h2>
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary mb-3">إضافة صفحة جديدة</a>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>المعرف (slug)</th>
                    <th>الحالة</th>
                    <th>تاريخ الإضافة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                <tr>
                    <td>{{ $page->id }}</td>
                    <td>{{ $page->title }}</td>
                    <td>{{ $page->slug }}</td>
                    <td>
                        @if($page->is_published)
                            <span class="badge bg-success">منشورة</span>
                        @else
                            <span class="badge bg-secondary">غير منشورة</span>
                        @endif
                    </td>
                    <td>{{ $page->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد صفحات حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $pages->links() }}
    </div>
</div>
@endsection

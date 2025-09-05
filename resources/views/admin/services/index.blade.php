@extends('layouts.admin')

@section('title', 'إدارة الخدمات')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة الخدمات</h2>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary mb-3">إضافة خدمة جديدة</a>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>الوصف</th>
                    <th>الحالة</th>
                    <th>تاريخ الإضافة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->title }}</td>
                    <td>{{ Str::limit($service->description, 50) }}</td>
                    <td>
                        @if($service->is_published)
                            <span class="badge bg-success">نشطة</span>
                        @else
                            <span class="badge bg-secondary">غير نشطة</span>
                        @endif
                    </td>
                    <td>{{ $service->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد خدمات حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $services->links() }}
    </div>
</div>
@endsection

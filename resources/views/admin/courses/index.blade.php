@extends('layouts.admin')

@section('title', 'إدارة الكورسات')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة الكورسات</h2>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary mb-3">إضافة كورس جديد</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ Str::limit($course->short_description, 50) }}</td>
                    <td>
                        @if($course->is_published)
                            <span class="badge bg-success">منشور</span>
                        @else
                            <span class="badge bg-secondary">غير منشور</span>
                        @endif
                    </td>
                    <td>{{ $course->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد كورسات حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $courses->links() }}
    </div>
</div>
@endsection

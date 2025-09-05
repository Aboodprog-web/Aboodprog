@extends('layouts.admin')

@section('title', 'إدارة المقالات')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">إدارة المقالات</h2>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary mb-3">إضافة مقال جديد</a>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>التصنيف</th>
                    <th>الكاتب</th>
                    <th>الحالة</th>
                    <th>تاريخ الإضافة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->category->name ?? '-' }}</td>
                    <td>{{ $post->user->name ?? '-' }}</td>
                    <td>
                        @if($post->is_published)
                            <span class="badge bg-success">منشور</span>
                        @else
                            <span class="badge bg-secondary">غير منشور</span>
                        @endif
                    </td>
                    <td>{{ $post->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد مقالات حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $posts->links() }}
    </div>
</div>
@endsection

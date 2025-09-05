@extends('layouts.admin')
@section('title','لوحة التحكم')
@section('content')
<div class="container fade-in">
    <h1 class="section-title">لوحة تحكم المدير</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;margin-bottom:2rem;">
        <div class="card"><div class="card-body"><b>الكورسات</b><div style="font-size:2rem;color:#4f8cff;">{{ $coursesCount }}</div></div></div>
        <div class="card"><div class="card-body"><b>المشاريع</b><div style="font-size:2rem;color:#4f8cff;">{{ $projectsCount }}</div></div></div>
        <div class="card"><div class="card-body"><b>المقالات</b><div style="font-size:2rem;color:#4f8cff;">{{ $postsCount }}</div></div></div>
        <div class="card"><div class="card-body"><b>الخدمات</b><div style="font-size:2rem;color:#4f8cff;">{{ $servicesCount }}</div></div></div>
        <div class="card"><div class="card-body"><b>رسائل جديدة</b><div style="font-size:2rem;color:#4f8cff;">{{ $contactsCount }}</div></div></div>
    </div>
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:1.5rem;margin-bottom:2rem;">
        <h2 style="color:#4f8cff;font-size:1.2rem;">إحصائيات الزيارات (آخر 30 يوم)</h2>
        <div id="visits-chart" style="height:300px;"></div>
    </div>
    <div style="background:#fff;border-radius:12px;box-shadow:0 2px 12px #0001;padding:1.5rem;">
        <h2 style="color:#4f8cff;font-size:1.2rem;">تفاعلات المحتوى (آخر 30 يوم)</h2>
        <div id="content-chart" style="height:300px;"></div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// مثال بياني بسيط (يجب ربط البيانات الحقيقية من $visitorStats و$contentStats)
const visitsCtx = document.getElementById('visits-chart').getContext('2d');
new Chart(visitsCtx, {
    type: 'line',
    data: {
        labels: @json($visitorStats->pluck('date')),
        datasets: [{
            label: 'عدد الزيارات',
            data: @json($visitorStats->pluck('page_views')),
            borderColor: '#4f8cff',
            backgroundColor: 'rgba(79,140,255,0.1)',
            tension: 0.4,
        }]
    },
    options: {responsive:true,plugins:{legend:{display:false}}}
});
const contentCtx = document.getElementById('content-chart').getContext('2d');
new Chart(contentCtx, {
    type: 'bar',
    data: {
        labels: @json($contentStats->pluck('content_type')),
        datasets: [{
            label: 'تفاعلات',
            data: @json($contentStats->pluck('likes')),
            backgroundColor: '#6ed0f6',
        }]
    },
    options: {responsive:true,plugins:{legend:{display:false}}}
});
</script>
@endpush
@endsection

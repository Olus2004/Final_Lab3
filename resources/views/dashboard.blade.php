@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5>Tổng khóa học</h5>
                <h2 class="mb-0">{{ $totalCourses }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5>Tổng học viên</h5>
                <h2 class="mb-0">{{ $totalStudents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5>Tổng doanh thu</h5>
                <h2 class="mb-0">{{ number_format($totalRevenue) }}đ</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <h5>Khóa hot nhất</h5>
                <h6 class="mb-0 fs-5">{{ $topCourse->name ?? 'Chưa có' }}</h6>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><strong>5 Khóa học mới nhất</strong></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên khóa học</th>
                    <th>Giá</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestCourses as $i => $course)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ number_format($course->price) }}đ</td>
                    <td><x-badge :status="$course->status" /></td>
                    <td>{{ $course->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>Thống kê theo khóa học</strong></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Khóa học</th>
                    <th>Giá</th>
                    <th>Số học viên</th>
                    <th>Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courseStats as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ number_format($course->price) }}đ</td>
                    <td>{{ $course->enrollments_count }}</td>
                    <td>{{ number_format($course->revenue) }}đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

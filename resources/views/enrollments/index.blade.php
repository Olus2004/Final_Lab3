@extends('layouts.master')

@section('title', 'Học viên - ' . $course->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-people"></i> Học viên: {{ $course->name }}</h2>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<div class="alert alert-info">
    <strong>Tổng số học viên:</strong> {{ $totalStudents }}
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên học viên</th>
                    <th>Email</th>
                    <th>Ngày đăng ký</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $i => $enrollment)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $enrollment->student->name }}</td>
                    <td>{{ $enrollment->student->email }}</td>
                    <td>{{ $enrollment->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Chưa có học viên đăng ký.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.master')

@section('title', 'Bài học - ' . $course->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-list-ul"></i> Bài học: {{ $course->name }}</h2>
    <div>
        <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Thêm bài học
        </a>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Thứ tự</th>
                    <th>Tiêu đề</th>
                    <th>Video URL</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lessons as $lesson)
                <tr>
                    <td><span class="badge bg-secondary">{{ $lesson->order }}</span></td>
                    <td>{{ $lesson->title }}</td>
                    <td>
                        @if($lesson->video_url)
                            <a href="{{ $lesson->video_url }}" target="_blank" class="text-primary">
                                <i class="bi bi-play-circle"></i> Xem
                            </a>
                        @else
                            <span class="text-muted">Không có</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i> Sửa
                        </a>
                        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa bài học này?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Chưa có bài học nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

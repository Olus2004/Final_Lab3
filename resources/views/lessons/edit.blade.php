@extends('layouts.master')

@section('title', 'Sửa bài học')

@section('content')
<h2 class="mb-4"><i class="bi bi-pencil"></i> Sửa bài học: {{ $lesson->title }}</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('courses.lessons.update', [$course, $lesson]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $lesson->title) }}">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea name="content" class="form-control" rows="4">{{ old('content', $lesson->content) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Video URL</label>
                <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror"
                    value="{{ old('video_url', $lesson->video_url) }}">
                @error('video_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Thứ tự <span class="text-danger">*</span></label>
                <input type="number" name="order" class="form-control @error('order') is-invalid @enderror"
                    value="{{ old('order', $lesson->order) }}" min="0">
                @error('order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Cập nhật
            </button>
            <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>
@endsection

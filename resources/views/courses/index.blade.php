@extends('layouts.master')

@section('title', 'Danh sách khóa học')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-journal-text"></i> Danh sách khóa học</h2>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm khóa học
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('courses.index') }}" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Tìm tên khóa học..."
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="price_min" class="form-control" placeholder="Giá từ"
                    value="{{ request('price_min') }}">
            </div>
            <div class="col-md-2">
                <input type="number" name="price_max" class="form-control" placeholder="Giá đến"
                    value="{{ request('price_max') }}">
            </div>
            <div class="col-md-2">
                <select name="sort_by" class="form-select">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Ngày tạo</option>
                    <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Giá</option>
                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Tên</option>
                    <option value="enrollments_count" {{ request('sort_by') == 'enrollments_count' ? 'selected' : '' }}>Số HV</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Ảnh</th>
                    <th>Tên khóa học</th>
                    <th>Giá</th>
                    <th>Trạng thái</th>
                    <th>Số bài học</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $i => $course)
                <tr>
                    <td>{{ $courses->firstItem() + $i }}</td>
                    <td>
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" width="60" class="rounded">
                        @else
                            <span class="text-muted">Không có</span>
                        @endif
                    </td>
                    <td>{{ $course->name }}</td>
                    <td>{{ number_format($course->price) }}đ</td>
                    <td><x-badge :status="$course->status" /></td>
                    <td>
                        <span class="badge bg-info">{{ $course->lessons->count() }} bài</span>
                    </td>
                    <td>
                        <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-sm btn-outline-info" title="Bài học">
                            <i class="bi bi-list-ul"></i>
                        </a>
                        <a href="{{ route('courses.enrollments.index', $course) }}" class="btn btn-sm btn-outline-success" title="Học viên">
                            <i class="bi bi-people"></i>
                        </a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning" title="Sửa">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Xóa">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">Chưa có khóa học nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $courses->links() }}
</div>
@endsection

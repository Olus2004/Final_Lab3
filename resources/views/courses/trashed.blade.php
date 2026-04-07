@extends('layouts.master')

@section('title', 'Khóa học đã xóa')

@section('content')
<h2 class="mb-4"><i class="bi bi-trash"></i> Khóa học đã xóa (Soft Delete)</h2>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên khóa học</th>
                    <th>Giá</th>
                    <th>Ngày xóa</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $i => $course)
                <tr>
                    <td>{{ $courses->firstItem() + $i }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ number_format($course->price) }}đ</td>
                    <td>{{ $course->deleted_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form action="{{ route('courses.restore', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">
                                <i class="bi bi-arrow-counterclockwise"></i> Khôi phục
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Không có khóa học nào đã xóa.</td>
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

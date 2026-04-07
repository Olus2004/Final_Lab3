<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
        public function index(Request $request)
    {
        $query = Course::with('lessons', 'enrollments');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        if ($sortBy == 'enrollments_count') {
            $query->withCount('enrollments')->orderBy('enrollments_count', $sortDir);
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        $courses = $query->paginate(6)->withQueryString();

        return view('courses.index', compact('courses'));
    }

        public function create()
    {
        return view('courses.create');
    }

        public function store(CourseRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $data['slug'] = Str::slug($data['name']);

        Course::create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Thêm khóa học thành công!');
    }

        public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

        public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Cập nhật khóa học thành công!');
    }

        public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Đã xóa khóa học (có thể khôi phục).');
    }

        public function trashed()
    {
        $courses = Course::onlyTrashed()->paginate(10);
        return view('courses.trashed', compact('courses'));
    }

        public function restore($id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $course->restore();

        return redirect()->route('courses.trashed')
            ->with('success', 'Đã khôi phục khóa học!');
    }
}

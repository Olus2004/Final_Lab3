<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
        public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();

        return view('lessons.index', compact('course', 'lessons'));
    }

        public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

        public function store(Request $request, Course $course)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'video_url' => 'nullable|url',
            'order'     => 'required|integer|min:0',
        ]);

        $course->lessons()->create([
            'title'     => $request->title,
            'content'   => $request->content,
            'video_url' => $request->video_url,
            'order'     => $request->order,
        ]);

        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Thêm bài học thành công!');
    }

        public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

        public function update(Request $request, Course $course, Lesson $lesson)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'video_url' => 'nullable|url',
            'order'     => 'required|integer|min:0',
        ]);

        $lesson->update([
            'title'     => $request->title,
            'content'   => $request->content,
            'video_url' => $request->video_url,
            'order'     => $request->order,
        ]);

        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Cập nhật bài học thành công!');
    }

        public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Đã xóa bài học!');
    }
}

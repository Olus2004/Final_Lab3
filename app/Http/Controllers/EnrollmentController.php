<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
        public function index(Course $course)
    {
        $enrollments = $course->enrollments()->with('student')->latest()->get();

        $totalStudents = $enrollments->count();

        return view('enrollments.index', compact('course', 'enrollments', 'totalStudents'));
    }

        public function create()
    {
        $courses = Course::all();

        return view('enrollments.create', compact('courses'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
        ]);

        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name'  => $request->name]
        );

        $daCoEnrollment = Enrollment::where('course_id', $request->course_id)
            ->where('student_id', $student->id)
            ->exists();

        if ($daCoEnrollment) {
            return back()->with('error', 'Học viên đã đăng ký khóa học này rồi!');
        }

        Enrollment::create([
            'course_id'  => $request->course_id,
            'student_id' => $student->id,
        ]);

        return redirect()->route('courses.enrollments.index', $request->course_id)
            ->with('success', 'Đăng ký thành công!');
    }
}

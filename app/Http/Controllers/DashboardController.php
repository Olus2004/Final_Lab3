<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();

        $totalStudents = Student::count();

        $totalRevenue = 0;
        $allEnrollments = Enrollment::with('course')->get();
        foreach ($allEnrollments as $enrollment) {
            $totalRevenue += $enrollment->course->price;
        }

        $topCourse = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->first();

        $latestCourses = Course::latest()->take(5)->get();

        $courseStats = Course::withCount('enrollments')->get();

        foreach ($courseStats as $course) {
            $course->revenue = $course->enrollments_count * $course->price;
        }

        return view('dashboard', compact(
            'totalCourses',
            'totalStudents',
            'totalRevenue',
            'topCourse',
            'latestCourses',
            'courseStats'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        return view('course', [
            'title' => 'Courses',
            'pagetitle' => 'COURSES',
            'courses' => Course::all(),
        ]);
    }

    public function show($code)
    {
        return view('showcourse', [
            'title' => 'Course Detail',
            'pagetitle' => 'COURSE DETAIL',
            'course' => Course::where('code', $code)->firstOrFail(),
        ]);
    }
}

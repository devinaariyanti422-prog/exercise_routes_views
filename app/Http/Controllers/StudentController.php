<?php

namespace App\Http\Controllers;

use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        return view('student', [
            'title' => 'Students',
            'pagetitle' => 'STUDENTS',
            'students' => Student::all(),
        ]);
    }

    public function show($code)
    {
        return view('showstudent', [
            'title' => 'Student Detail',
            'pagetitle' => 'STUDENT DETAIL',
            'student' => Student::where('code', $code)->firstOrFail(),
        ]);
    }
}

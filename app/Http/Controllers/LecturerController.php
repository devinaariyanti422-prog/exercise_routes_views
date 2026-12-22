<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;

class LecturerController extends Controller
{
    public function index()
    {
        return view('lecturer', [
            'title' => 'Lecturers',
            'pagetitle' => 'LECTURERS',
            'lecturers' => Lecturer::all(),
        ]);
    }

    public function show($id)
    {
        return view('showlecturer', [
            'title' => 'Lecturer Detail',
            'pagetitle' => 'LECTURER DETAIL',
            'lecturer' => Lecturer::findOrFail($id),
        ]);
    }
}

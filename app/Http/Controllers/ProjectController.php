<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function home(){
        return view('home', [
        "title" => "Home",
        "pagetitle" => "WELCOME HOME"
    ]);
    }

    public function index()
    {
        return view('myproject', [
            "title" => "My Project",
            "pagetitle" => "MY PROJECT",
            "projects" => Project::all()
        ]);
    }

    public function show($code)
    {
        return view('showproject', [
            "title" => "Project",
            "project" => Project::where('code', $code)->firstOrFail()
        ]);
    }

    public function contact(){
        return view('contact', [
        "title" => "Contact",
        "pagetitle" => "CONTACT",
        "myname" => "Hello my name is Ina Devina",
        "email" => "idevina01@student.ciputra.ac.id"
    ]);
    }
}

@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>
    <h2 style="color: white;">{{ $course->name }}</h2>
    <p>Code: {{ $course->code }}</p>
    <p>Description: {{ $course->description }}</p>
    <a href="/courses" style="color: yellow;">Back to Courses</a>
@endsection

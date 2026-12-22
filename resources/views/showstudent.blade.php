@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>
    <h2 style="color: white;">{{ $student->name }}</h2>
    <p>Code: {{ $student->code }}</p>
    <p>Email: {{ $student->email }}</p>
    <p>Major: {{ $student->major }}</p>
    <p>Semester: {{ $student->semester }}</p>
    <a href="/students" style="color: yellow;">Back to Students</a>
@endsection

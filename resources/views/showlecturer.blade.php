@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>
    <h2 style="color: white;">{{ $lecturer->name }}</h2>
    <p>Email: {{ $lecturer->email }}</p>
    <p>Department: {{ $lecturer->department }}</p>
    <a href="/lecturers" style="color: yellow;">Back to Lecturers</a>
@endsection

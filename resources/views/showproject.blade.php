@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>
    <h2>{{ $project->name }}</h2>
    <p>Code: {{ $project->code }}</p>
    <p>Course: {{ $project->course }}</p>
    <p>Description: {{ $project->description }}</p>
    <a href="/project">Back to My Projects</a>
@endsection
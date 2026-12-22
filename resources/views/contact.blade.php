@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>
    <p>{{ $myname }}</p>
    <p>Contact me at <a href="mailto:{{ $email }}">{{ $email }}</a></p>
@endsection
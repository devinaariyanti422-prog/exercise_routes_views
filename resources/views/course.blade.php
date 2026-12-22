@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>

    <table border="1">
        <tr>
            <th>NO</th>
            <th>CODE</th>
            <th>COURSE NAME</th>
            <th>DESCRIPTION</th>
            <th>DETAIL</th>
        </tr>

        @foreach ($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $course->code }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->description }}</td>
                <td><a href="/courses/{{ $course->code }}" style="color: yellow;">View Detail</a></td>
            </tr>
        @endforeach
    </table>
@endsection

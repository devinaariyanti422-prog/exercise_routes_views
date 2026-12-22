@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>

    <table border="1">
        <tr>
            <th>NO</th>
            <th>CODE</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>MAJOR</th>
            <th>SEMESTER</th>
            <th>DETAIL</th>
        </tr>

        @foreach ($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->code }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->major }}</td>
                <td>{{ $student->semester }}</td>
                <td><a href="/students/{{ $student->code }}" style="color: yellow;">View Detail</a></td>
            </tr>
        @endforeach
    </table>
@endsection

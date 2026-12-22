@extends('layout.mainlayout')

@section('title', $title)

@section('content')
    <h1>{{ $pagetitle }}</h1>

    <table border="1">
        <tr>
            <th>NO</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>DEPARTMENT</th>
            <th>DETAIL</th>
        </tr>

        @foreach ($lecturers as $lecturer)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $lecturer->name }}</td>
                <td>{{ $lecturer->email }}</td>
                <td>{{ $lecturer->department }}</td>
                <td><a href="/lecturers/{{ $lecturer->id }}" style="color: yellow;">View Detail</a></td>
            </tr>
        @endforeach
    </table>
@endsection

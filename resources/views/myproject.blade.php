@extends('layout.mainlayout')

@section('title', $title)

@section('content')

    <h1>{{ $pagetitle }}</h1>     

    <table border="1">
        <tr>
            <th>PROJECT</th>
            <th>DESCRIPTION</th>
        </tr>
        <tr>
            <td>First Project</td>
            <td>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                sed do eiusmod tempor incididunt ut labore et dolore magna
                aliqua. Ut enim ad minim veniam.</td>
        </tr>
    </table>

    <table border="1">
        <tr>
            <th>PROJECT</th>
            <th>DESCRIPTION</th>
        </tr>
        @for($i = 1; $i <= 10; $i++)
        <tr>
            <td>Project {{ $i }}</td>
            <td>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                sed do eiusmod tempor incididunt ut labore et dolore magna
                aliqua. Ut enim ad minim veniam.</td>
        </tr>
        @endfor
    </table>

    <table border="1">
        <tr>
            <th>PROJECT</th>
            <th>SEMESTER</th>
            <th>DESCRIPTION</th>
        </tr>

        @for($i = 1; $i <= 10; $i++)
            @if ($i%2 == 0)
                @php($semester = "EVEN")
            @else 
                @php($semester = "ODD")
            @endif

            <tr>
                <td>Project {{ $i }}</td>
                <td>{{ $semester }}</td>
                <td>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                    sed do eiusmod tempor incididunt ut labore et dolore magna
                    aliqua. Ut enim ad minim veniam.</td>
            </tr>
        @endfor
    </table>

    <table border="1">
        <tr>
            <th>NO</th>
            <th>PROJECT</th>
            <th>SEMESTER</th>
            <th>DESCRIPTION</th>
        </tr>

        @php ($i=0)
        @foreach ($projects as $pro)
            @php ($i++)
            @if ($i%2 == 0)
                @php($semester = "EVEN")
            @else 
                @php($semester = "ODD")         
            @endif
        <tr>
            <td>{{ $i }}</td>
            <td>{{ $pro->name }}</td>
            <td>{{ $semester }}</td>
            <td>
                @if ($i == 1)
                    My very FIRST project
                @elseif ($i == count($projects))
                    My LAST project
                @else
                    Lorem ipsum dolor sit amet.
                @endif
            </td>
        </tr>
        @endforeach
    </table>

    <table border="1">
        <tr>
            <th>NO</th>
            <th>CODE</th>
            <th>PROJECT</th>
            <th>SEMESTER</th>
            <th>DESCRIPTION</th>
        </tr>

        @foreach ($projects as $pro)
            @if ($loop->even)
                @php($semester = "EVEN")
            @else 
                @php($semester = "ODD")         
            @endif
        <tr>
            <td>{{ $loop->index+1 }}</td>
            <td>{{ $pro['code'] }}</td>
            <td>{{ $pro->name }}</td>
            <td>{{ $semester }}</td>
            <td>
                @if ($loop->first)
                    My very FIRST project
                @elseif ($loop->last)
                    My LAST project
                @else
                    Lorem ipsum dolor sit amet.
                @endif
            </td>
        </tr>
        @endforeach
    </table>
@endsection
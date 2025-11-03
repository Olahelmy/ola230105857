@extends('layout')

@section('title', 'Transcript')

@section('content')
<div class="card p-4 shadow">
    <h2 class="text-center mb-4">Student Transcript</h2>

    <div class="mb-3">
        <p><strong>Name:</strong> {{$student->name}}</p>
        <p><strong>ID:</strong> {{$student->id}}</p>
        <p><strong>Term:</strong> {{$student->term}}</p>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Course Code</th>
                <th>Course Title</th>
                <th>Grade</th>
                <th>Credit Hours</th>
            </tr>
        </thead>
        <tbody>
            @foreach($student->courses as $course)
            <tr>
                <td>{{$course->code}}</td>
                <td>{{$course->title}}</td>
                <td>{{$course->grade}}</td>
                <td>{{$course->credit}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

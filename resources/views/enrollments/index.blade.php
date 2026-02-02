@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Enrollments</h2>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary mb-3">Enroll Student</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Student</th>
            <th>Course</th>
            <th>Enrolled Date</th>
            <th>Actions</th>
        </tr>

        @foreach($students as $student)
            @foreach($student->courses as $course)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $course->course_name }}</td>
                <td>{{ $course->pivot->enrolled_date }}</td>
                <td>
                    <a href="{{ route('enrollments.edit', [$student->id, $course->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('enrollments.destroy', [$student->id, $course->id]) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Remove enrollment?')" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        @endforeach
    </table>
</div>
@endsection

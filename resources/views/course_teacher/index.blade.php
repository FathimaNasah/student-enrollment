@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Course – Teacher Assignments</h2>
    <a href="{{ route('course_teacher.create') }}" class="btn btn-primary mb-3">Add Course – Teacher</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Course</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($courses as $course)
            @foreach($course->teachers as $teacher)
                <tr>
                    <td>{{ $course->course_name }}</td>
                    <td>{{ $teacher->name }}</td>
                    <td>
                        <a href="{{ route('course_teacher.edit', [$course->id, $teacher->id]) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('course_teacher.destroy', [$course->id, $teacher->id]) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Remove this assignment?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @endforeach
        </tbody>
    </table>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Assign Teacher to Course</h2>

    <form action="{{ route('course_teacher.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->course_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control" required>
                <option value="">-- Select Teacher --</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Assign</button>
    </form>
</div>
@endsection

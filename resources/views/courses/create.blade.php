@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Course</h2>

    <a href="{{ route('courses.index') }}" class="btn btn-secondary mb-3">Back to Courses</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Course Name</label>
            <input type="text" name="course_name" class="form-control" value="{{ old('course_name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Course Code</label>
            <input type="text" name="course_code" class="form-control" value="{{ old('course_code') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Course</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Course – Teacher</h2>

    <a href="{{ route('course_teacher.index') }}" class="btn btn-secondary mb-3">
        Back
    </a>

    <form action="{{ route('course_teacher.update', [$course->id, $teacher->id]) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" class="form-control"
                   value="{{ $course->course_name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Teacher</label>
            <select name="teacher_id" class="form-control" required>
                @foreach($teachers as $t)
                    <option value="{{ $t->id }}"
                        {{ $t->id == $teacher->id ? 'selected' : '' }}>
                        {{ $t->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">
            Update
        </button>
    </form>
</div>
@endsection

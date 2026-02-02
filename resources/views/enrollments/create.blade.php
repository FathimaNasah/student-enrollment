@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="my-4">Enroll Student in Courses</h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enrollments.store') }}" method="POST">
        @csrf

        {{-- Student --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}"
                        {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Courses (Many to Many) --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Courses</label>

            <div class="border rounded p-3">
                @foreach ($courses as $course)
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="course_ids[]"
                            value="{{ $course->id }}"
                            id="course{{ $course->id }}"
                            {{ in_array($course->id, old('course_ids', [])) ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="course{{ $course->id }}">
                            {{ $course->course_name }}
                            <small class="text-muted">({{ $course->course_code }})</small>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Enrollment Date --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Enrollment Date</label>
            <input
                type="date"
                name="enrolled_date"
                class="form-control"
                value="{{ old('enrolled_date', date('Y-m-d')) }}"
                required
            >
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary">
            Enroll Student
        </button>
    </form>
</div>
@endsection

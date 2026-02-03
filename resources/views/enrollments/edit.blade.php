@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Enrollment</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('enrollments.update', [$student->id, $course->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Student</label>
            <input type="text" class="form-control" value="{{ $student->name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" class="form-control" value="{{ $course->course_name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Enrollment Date</label>
            <input type="date" name="enrolled_date" class="form-control" value="{{ $course->pivot->enrolled_date ?? old('enrolled_date') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Enrollment</button>
    </form>
</div>
@endsection

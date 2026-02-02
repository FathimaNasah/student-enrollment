@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Teacher</h2>

    <a href="{{ route('teachers.index') }}" class="btn btn-secondary mb-3">Back to Teachers</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Teacher</button>
    </form>
</div>
@endsection

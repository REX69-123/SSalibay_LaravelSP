@extends('layout')
@section('title', 'Edit Student')
@section('content')
    <h2>Edit Student</h2>
    <form action="{{ route('students.update', $student->id) }}" method="POST" class="bg-white p-4 shadow-sm">
        @csrf
        @method('PUT') <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control" value="{{ old('course', $student->course) }}" required>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
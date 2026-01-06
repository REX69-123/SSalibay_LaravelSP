@extends('layout')
@section('title', 'Edit Student')
@section('content')
    <h2>Edit Student</h2>
    <form class="bg-white p-4 shadow-sm">
        <div class="mb-3"><label class="form-label">Full Name</label><input type="text" class="form-control" value="John Doe"></div>
        <div class="mb-3"><label class="form-label">Course</label><input type="text" class="form-control" value="BSIT"></div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
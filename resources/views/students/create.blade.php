@extends('layout')
@section('title', 'Add Student')
@section('content')
    <h2>Add New Student</h2>
    <form class="bg-white p-4 shadow-sm">
        <div class="mb-3"><label class="form-label">Full Name</label><input type="text" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Course</label><input type="text" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Save Student</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
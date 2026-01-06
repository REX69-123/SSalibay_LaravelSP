@extends('layout')
@section('title', 'Student Profile')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Student Profile</div>
        <div class="card-body">
            <p><strong>Name:</strong> John Doe</p>
            <p><strong>Email:</strong> john@example.com</p>
            <p><strong>Course:</strong> BSIT</p>
            <p><strong>Year Level:</strong> 3rd Year</p>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Student List</a>
        </div>
    </div>
@endsection
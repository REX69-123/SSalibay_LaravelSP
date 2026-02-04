@extends('layout')
@section('title', 'Student Profile')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Student Profile</div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Course:</strong> {{ $student->course }}</p>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Student List</a>
        </div>
    </div>
@endsection
@extends('layout')
@section('title', 'Welcome to the Student Portal')
@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <h1>Welcome to the Student Portal</h1>
        <p>This system allows you to manage student records efficiently.</p>
        <a href="{{ route('students.index') }}" class="btn btn-primary btn-lg">View Student List</a>
    </div>
@endsection
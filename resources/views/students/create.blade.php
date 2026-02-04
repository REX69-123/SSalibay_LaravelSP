@extends('layout')

@section('title', 'Add Student')

@section('content')
    <h1>Add New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div>
            <label>Name:</label><br>
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
        </div>
        <br>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        </div>
        <br>
        <div>
            <label>Course:</label><br>
            <input type="text" name="course" placeholder="Course" value="{{ old('course') }}" required>
        </div>
        <br>
        <button type="submit">Save Student</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
@endsection
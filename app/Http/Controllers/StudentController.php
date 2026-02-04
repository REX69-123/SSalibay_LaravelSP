<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index() {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create() {
        return view('students.create');
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'course' => 'required'
        ]);

        Student::create($validatedData);
        return redirect()->route('students.index')->with('success', 'Student added!');
    }

    public function show($id) {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id) {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id) {
        $student = Student::findOrFail($id);
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'course' => 'required'
        ]);
        $student->update($validatedData);
        return redirect()->route('students.index')->with('success', 'Student updated!');
    }
}
@extends('layout')

@section('title', 'Student Directory')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">Student Directory</h5>
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm rounded-pill">
                <i class="bi bi-plus-lg"></i> Add Student
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-medium">John Doe</td>
                        <td>BS Information Technology</td>
                        <td><span class="badge bg-info-subtle text-info border border-info-subtle">3rd Year</span></td>
                        <td class="text-end pe-4">
                            <x-button :href="route('students.show')" type="outline-secondary">View</x-button>
                            <x-button :href="route('students.edit')" type="warning">Edit</x-button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
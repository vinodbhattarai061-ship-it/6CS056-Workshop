@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="page-header">
        <h1>Student Details</h1>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
    </div>

    <div class="detail-row"><strong>ID:</strong> {{ $student->id }}</div>
    <div class="detail-row"><strong>Name:</strong> {{ $student->name }}</div>
    <div class="detail-row"><strong>Email:</strong> {{ $student->email }}</div>
    <div class="detail-row"><strong>Phone:</strong> {{ $student->phone }}</div>
    <div class="detail-row"><strong>Address:</strong> {{ $student->address ?? '-' }}</div>
    <div class="detail-row"><strong>Date of Birth:</strong> {{ $student->date_of_birth ?? '-' }}</div>

    <div class="actions" style="margin-top: 1.25rem;">
        <a href="{{ route('students.edit', $student->id) }}" class="btn">Edit Student</a>
        <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Student</button>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="page-header">
        <h1>Course Details</h1>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>

    <div class="detail-row"><strong>ID:</strong> {{ $course->id }}</div>
    <div class="detail-row"><strong>Name:</strong> {{ $course->name }}</div>
    <div class="detail-row"><strong>Description:</strong> {{ $course->description ?? '-' }}</div>
    <div class="detail-row"><strong>Duration:</strong> {{ $course->duration }} weeks</div>
    <div class="detail-row"><strong>Fee:</strong> {{ number_format((float) $course->fee, 2) }}</div>
    <div class="detail-row"><strong>Difficulty:</strong> {{ $course->difficulty }}</div>
    <div class="detail-row"><strong>Status:</strong> {{ $course->is_active ? 'Active' : 'Inactive' }}</div>

    <div class="actions" style="margin-top: 1.25rem;">
        <a href="{{ route('courses.edit', $course->id) }}" class="btn">Edit Course</a>
        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Course</button>
        </form>
    </div>
@endsection

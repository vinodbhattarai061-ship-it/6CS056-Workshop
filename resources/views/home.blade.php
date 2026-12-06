@extends('layouts.app')

@section('title', 'Training Institute - Week 1')

@section('content')
    <h1>Training Institute Management System</h1>
    <p>Week 1 Foundation: Manage Students and Courses.</p>

    <div class="actions" style="margin-top: 1.25rem;">
        <a href="{{ route('students.index') }}" class="btn">Manage Students</a>
        <a href="{{ route('courses.index') }}" class="btn">Manage Courses</a>
    </div>
@endsection

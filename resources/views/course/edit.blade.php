@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="page-header">
        <h1>Edit Course</h1>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>

    @include('partials.errors')

    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('course._form', ['course' => $course])
        <button type="submit" class="btn">Update Course</button>
    </form>
@endsection

@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="page-header">
        <h1>Create Course</h1>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course._form')
        <button type="submit" class="btn">Create Course</button>
    </form>
@endsection

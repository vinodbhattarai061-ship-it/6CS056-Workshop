@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="page-header">
        <h1>Edit Student</h1>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
    </div>

    @include('partials.errors')

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('student._form', ['student' => $student])
        <button type="submit" class="btn">Update Student</button>
    </form>
@endsection

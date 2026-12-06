@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <div class="page-header">
        <h1>Create Student</h1>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
    </div>

    @include('partials.errors')

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('student._form')
        <button type="submit" class="btn">Create Student</button>
    </form>
@endsection

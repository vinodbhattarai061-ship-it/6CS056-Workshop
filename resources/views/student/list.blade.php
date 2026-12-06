@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary">View</a>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

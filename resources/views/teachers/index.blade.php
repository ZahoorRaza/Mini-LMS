@extends('layouts.app')

@section('content')
<h1>All Teachers</h1>
<a href="{{ route('teachers.create') }}" class="btn btn-primary mb-2">Add Teacher</a>
<table class="table table-bordered">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Actions</th>
    </tr>
    @foreach($teachers as $teacher)
    <tr>
        <td>{{ $teacher->id }}</td>
        <td>{{ $teacher->name }}</td>
        <td>{{ $teacher->email }}</td>
        <td>{{ $teacher->phone }}</td>
        <td>{{ $teacher->department }}</td>
        <td>
            <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection

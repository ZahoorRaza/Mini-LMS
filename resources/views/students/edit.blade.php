@extends('layouts.app')

@section('content')
<h1>Edit Student</h1>
<form method="POST" action="{{ route('students.update', $student->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $student->email }}" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ $student->phone }}" required>
    </div>
    <div class="mb-3">
        <label>Roll Number</label>
        <input type="text" name="roll_number" class="form-control" value="{{ $student->roll_number }}" required>
    </div>
    <div class="mb-3">
        <label>Program</label>
        <input type="text" name="program" class="form-control" value="{{ $student->program }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection

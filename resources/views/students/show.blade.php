@extends('layouts.app')

@section('content')
    <h2>Student Details</h2>

    <ul>
        <li><strong>ID:</strong> {{ $student->id }}</li>
        <li><strong>Name:</strong> {{ $student->name }}</li>
        <li><strong>Email:</strong> {{ $student->email }}</li>
        <li><strong>Date of Birth:</strong> {{ $student->date_of_birth }}</li>
    </ul>

    <div class="actions">
        <a href="{{ route('students.edit', $student) }}">Edit</a>
        <a href="{{ route('students.index') }}">Back</a>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <h2>Teacher Details</h2>

    <ul>
        <li><strong>ID:</strong> {{ $teacher->id }}</li>
        <li><strong>Name:</strong> {{ $teacher->name }}</li>
        <li><strong>Email:</strong> {{ $teacher->email }}</li>
        <li><strong>Subject:</strong> {{ $teacher->subject }}</li>
    </ul>

    <div class="actions">
        <a href="{{ route('teachers.edit', $teacher) }}">Edit</a>
        <a href="{{ route('teachers.index') }}">Back</a>
    </div>
@endsection

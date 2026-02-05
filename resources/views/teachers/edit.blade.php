@extends('layouts.app')

@section('content')
    <h2>Edit Teacher</h2>

    <form method="POST" action="{{ route('teachers.update', $teacher) }}">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $teacher->name) }}" maxlength="20" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $teacher->email) }}" required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="subject">Subject</label>
        <input id="subject" type="text" name="subject" value="{{ old('subject', $teacher->subject) }}" maxlength="50" required>
        @error('subject')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Update Teacher</button>
        <a href="{{ route('teachers.index') }}">Cancel</a>
    </form>
@endsection

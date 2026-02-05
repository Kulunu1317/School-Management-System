@extends('layouts.app')

@section('content')
    <h2>Edit Student</h2>

    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" maxlength="20" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="date_of_birth">Date of Birth</label>
        <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}" required>
        @error('date_of_birth')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Update Student</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>
@endsection

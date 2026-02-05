@extends('layouts.app')

@section('content')
    <h2>Add Teacher</h2>

    <form method="POST" action="{{ route('teachers.store') }}">
        @csrf

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="20" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="subject">Subject</label>
        <input id="subject" type="text" name="subject" value="{{ old('subject') }}" maxlength="50" required>
        @error('subject')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Create Teacher</button>
        <a href="{{ route('teachers.index') }}">Cancel</a>
    </form>
@endsection

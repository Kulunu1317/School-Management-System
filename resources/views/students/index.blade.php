@extends('layouts.app')

@section('content')
    <div class="actions">
        <h2>Students</h2>
        <a href="{{ route('students.create') }}">Add Student</a>
    </div>

    <form method="GET" action="{{ route('students.index') }}">
        <label for="q">Search by name or email</label>
        <input id="q" type="text" name="q" value="{{ $query }}" placeholder="e.g. john or john@example.com">
        <button type="submit">Search</button>
        <a href="{{ route('students.index') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->date_of_birth }}</td>
                <td class="actions">
                    <a href="{{ route('students.show', $student) }}">View</a>
                    <a href="{{ route('students.edit', $student) }}">Edit</a>
                    <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $students->links() }}
@endsection

@extends('layouts.app')

@section('content')
    <div class="actions">
        <h2>Teachers</h2>
        <a href="{{ route('teachers.create') }}">Add Teacher</a>
    </div>

    <form method="GET" action="{{ route('teachers.index') }}">
        <label for="q">Search by name or email</label>
        <input id="q" type="text" name="q" value="{{ $query }}" placeholder="e.g. jane or jane@example.com">
        <button type="submit">Search</button>
        <a href="{{ route('teachers.index') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($teachers as $teacher)
            <tr>
                <td>{{ $teacher->id }}</td>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ $teacher->subject }}</td>
                <td class="actions">
                    <a href="{{ route('teachers.show', $teacher) }}">View</a>
                    <a href="{{ route('teachers.edit', $teacher) }}">Edit</a>
                    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('Delete this teacher?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No teachers found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $teachers->links() }}
@endsection

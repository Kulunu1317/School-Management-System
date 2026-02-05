<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        $teachers = Teacher::when($query, function ($builder) use ($query) {
            $builder->where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%");
        })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('teachers.index', [
            'teachers' => $teachers,
            'query' => $query,
        ]);
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:teachers,email'],
            'subject' => ['required', 'string', 'max:50'],
        ]);

        Teacher::create($data);

        return redirect()->route('teachers.index')
            ->with('status', 'Teacher created successfully.');
    }

    public function show(Teacher $teacher)
    {
        return view('teachers.show', [
            'teacher' => $teacher,
        ]);
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', [
            'teacher' => $teacher,
        ]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:teachers,email,' . $teacher->id],
            'subject' => ['required', 'string', 'max:50'],
        ]);

        $teacher->update($data);

        return redirect()->route('teachers.index')
            ->with('status', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('status', 'Teacher deleted successfully.');
    }
}

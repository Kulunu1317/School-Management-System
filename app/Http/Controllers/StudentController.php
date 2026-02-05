<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        $students = Student::when($query, function ($builder) use ($query) {
            $builder->where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%");
        })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'query' => $query,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:students,email'],
            'date_of_birth' => ['required', 'date'],
        ]);

        Student::create($data);

        return redirect()->route('students.index')
            ->with('status', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:students,email,' . $student->id],
            'date_of_birth' => ['required', 'date'],
        ]);

        $student->update($data);

        return redirect()->route('students.index')
            ->with('status', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('status', 'Student deleted successfully.');
    }
}

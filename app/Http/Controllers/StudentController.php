<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view("student.index");
    }

    public function data(Request $request)
    {
        $page_size = 5;

        $search = $request->input('search', '');

        $page = max(1, (int) $request->input('page', 1));

        $query = Student::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $total = $query->count();

        $last_page = max(1, (int) ceil($total / $page_size));

        $page = min($page, $last_page);

        $students = $query
            ->orderBy('name')
            ->orderBy('id')
            ->skip(($page - 1) * $page_size)
            ->take($page_size)
            ->get();

        $students->each(function ($student) {
            $student->append('age');
        });

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $last_page
        ]);
    }

    public function create()
    {
        return view("student.create");
    }

    public function store(Request $request)
    {
        $validation = $request->validate([
            "name" => "required|max:100",
            "email" => "required|max:256|email",
            "phone" => "nullable|max:20",
            "address" => "nullable",
            "date_of_birth" => "required|date"
        ]);

        Student::create($validation);

        return redirect()
            ->route("students.index")
            ->with("success", "Student created successfully");
    }

    public function show(Student $student)
    {
        return view("student.show", compact("student"));
    }

    public function edit(Student $student)
    {
        return view("student.edit", compact("student"));
    }

    public function update(Request $request, Student $student)
    {
        $validation = $request->validate([
            "name" => "required|max:100",
            "email" => "required|max:256|email",
            "phone" => "nullable|max:20",
            "address" => "nullable",
            "date_of_birth" => "required|date"
        ]);

        $student->update($validation);

        return redirect()
            ->route("students.index")
            ->with("success", "Student Edited Successfully");
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route("students.index")
            ->with("success", "Student Deleted Successfully");
    }
}
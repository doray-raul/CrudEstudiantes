<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Career;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('career')->orderBy('nombre')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $careers = Career::orderBy('nombre')->get();
        return view('students.create', compact('careers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'correo'    => 'required|email|unique:students,correo',
            'semestre'  => 'required|integer|min:1|max:12',
            'career_id' => 'required|exists:careers,id',
        ]);

        Student::create($request->only('nombre', 'correo', 'semestre', 'career_id'));

        return redirect()->route('students.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

    public function show(Student $student)
    {
        return redirect()->route('students.index');
    }

    public function edit(Student $student)
    {
        $careers = Career::orderBy('nombre')->get();
        return view('students.edit', compact('student', 'careers'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'correo'    => 'required|email|unique:students,correo,' . $student->id,
            'semestre'  => 'required|integer|min(1)|max(12)',
            'career_id' => 'required|exists:careers,id',
        ]);

        $student->update($request->only('nombre', 'correo', 'semestre', 'career_id'));

        return redirect()->route('students.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }
}

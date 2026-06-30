<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'birth_date' => 'required',
            'parents_phone_number' => 'required',
            'registration_date' => 'required',
            'class' => 'required',
            'status' => 'required',
        ]);

        Student::create([
            'user_id' => 1,
            'name' => $request->name,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'parents_phone_number' => $request->parents_phone_number,
            'registration_date' => $request->registration_date,
            'class' => $request->class,
            'status' => $request->status,
        ]);

        return redirect()->route('students.index')->with('success', 'Data produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {

        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'birth_date' => 'required',
            'parents_phone_number' => 'required',
            'registration_date' => 'required',
            'class' => 'required',
            'status' => 'required',
        ]);

        $student->update([
            'user_id' => 1,
            'name' => $request->name,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'parents_phone_number' => $request->parents_phone_number,
            'registration_date' => $request->registration_date,
            'class' => $request->class,
            'status' => $request->status,

        ]);
        return redirect()->route('students.index')->with('success', 'Data student berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data student berhasil dihapus');
    }
}

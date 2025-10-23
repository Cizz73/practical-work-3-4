<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentsController extends Controller
{
    public function create()
    {
        $city = City::all();
        return view('students.create', compact('city'));
        //return view('students.create');

    }

    public function store(Request $request)
    {
        //validate data
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'required|digits:10|unique:students,phone',
            'address' => 'required|string|min:2|max:255',
            'city_id' => 'required|exists:cities,id',

        ]);

        //dd('ok');
        Student::create($request->all());
        return back()->with('success', 'Student added successfully');
    }
    public function index() 
    {
        //$students = Student::orderBy('created_at', 'desc')->paginate(5);
        //или
        $students = Student::with('city')->orderByDesc('created_at')->paginate(5);
        return view('students.index', compact('students'));

    }

public function show(Student $student) 
    {
        //$student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }
public function destroy(Student $student) 
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }

    public function update(Request $request, Student $student)
    {
$request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($student->id)
            ],
            'phone' => [
                'required',
                'digits:10',
                Rule::unique('students', 'phone')->ignore($student->id)
            ],
            'address' => 'required|string|min:2|max:255',
            'city_id' => 'required|exists:cities,id',
        ]);


        //$request->all() — это все данные, которые пришли из формы.
        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }
public function edit(Student $student)
    {
        $cities = City::all();
        //return view('students.edit', compact('student'));
        return view('students.edit', compact('student', 'cities'));

    }


}

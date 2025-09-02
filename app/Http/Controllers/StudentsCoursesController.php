<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentCourse;
use App\Models\Student;
use App\Models\Course;

class StudentsCoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students_courses = StudentCourse::with(['student','course'])->get();
         return view("students_courses.index", compact("students_courses"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view("students_courses.create", compact("students","courses"));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
        "student_id"=> "required",
        "course_id"=>"required"
        ]);
        StudentCourse::create($data);
        return redirect()->route('students_courses.index')->with('success','تم اضافة الحجز بنجاح');    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $students_courses = StudentCourse::with(['student','course'])->findOrFail($id);
        $students = Student::all();
        $courses = Course::all();

        return view('students_courses.edit', compact('students_courses','students','courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $studentsCourse = StudentCourse::find($id);
       $data = $request->validate([
        'student_id'=> 'required',
        'course_id'=> 'required'
       ]);

       $studentsCourse->update($data);
       return redirect()->route('students_courses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $studentCourse = StudentCourse::find($id);
        $studentCourse->delete();
        return redirect()->route('students_courses.index')->with('success','تم حذف الحجز بنجاح');
    }
}

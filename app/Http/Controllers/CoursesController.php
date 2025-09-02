<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return view('courses.index')->with('courses' , $courses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("courses.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data =  $request->validate([
            "name"=> "required|string|max:100|unique:courses,name",
            "cost"=> "nullable|numeric|min:0",
            "hours"=> "nullable|integer"            
        ]);    
        
        course::create($data);
        return redirect()->route('courses.index')->with('success','تم اضافة الكورس بنجاح');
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
        $courses = Course::find($id);
        return view('courses.edit',compact("courses"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::find($id);
        $data = $request->validate([
            "name"=> "required|string|max:100|unique:courses,name,". $id,
            "cost"=> "nullable|numeric|min:0",
            "hours"=> "nullable|integer"                       
        ]);
       
        $course->update($data);
        return redirect()->route('courses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Course::find($id)->delete();

       return redirect()->route('courses.index')->with('success','تم حذف الكورس بنجاح');;
    }
}

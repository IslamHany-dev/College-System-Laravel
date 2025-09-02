<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; 
use App\Models\Doctor; 

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('doctor')->get();
         return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $doctors = Doctor::all();

        return view("students.create", compact("doctors"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data =  $request->validate([
            "name"=> "required|string|max:100",
            "age"=> "nullable|integer|min:18|max:120",
            "address"=> "required|string",
            "gender"=> "required",
            "doctor_id"=> "nullable"
        ]);    
        if($data["age"] == null){
            $data["age"] = 18;
        }  
        Student::create($data);
        return redirect()->route('students.index')->with('success','تم اضافة الطالب بنجاح');    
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
        $students = Student::find($id);
        $doctors = Doctor::all();
        return view('students.edit',compact("students","doctors"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $students = Student::find($id);
        $data = $request->validate([
            "name"=> "required|string|min:3|max:100",
            "age"=> "required|integer|min:18|max:120",
            "address"=> "required|string|min:3|max:100",
            "gender"=> "required",
            "doctor_id"=> "nullable|integer"            
        ]);
        
        $students->update($data);
        return redirect()->route('students.index');    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Student::find($id)->delete();
        return redirect()->route('students.index')->with('success','تم حذف الطالب بنجاح');    
    }
}

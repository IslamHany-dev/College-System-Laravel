<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::all();       
        return view('departments.index',compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        $departments = Department::all();        
        return view("departments.create",compact("departments"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data =  $request->validate([
            "name"=> "required|string|max:100|unique:departments,name"                              
        ]);
        
        Department::create($data);
        return redirect()->route('departments.index')->with('success','تم اضافة القسم بنجاح');;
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
        $department = Department::findOrFail($id);        
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            "name"=> "required|string|unique:departments,name,".$id                              
        ]);
    
        $departments = Department::findOrFail($id);
        $departments->update($data);
    
        return redirect()->route("departments.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
         $department->delete();
         return redirect()->route('departments.index')->with('success','تم حذف القسم بنجاح');; 
    }
}

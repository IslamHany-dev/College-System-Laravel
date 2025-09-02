<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeesController extends Controller
{
  /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();
        $managers = Employee::all();
        return view('employees.index',compact('employees','managers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        $managers = Employee::whereIn('id', Employee::select('manager_id'))
        ->select('id as manager_id', 'name')
        ->distinct()
        ->get();
          
        return view("employees.create",compact("managers"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data =  $request->validate([
            "name"=> "required|min:3|string|max:100",
            "manager_id"=> "nullable|integer"                   
        ]);
        
        Employee::create($data);
        return redirect()->route('employees.index')->with('success','تم اضافة الموظف بنجاح');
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
        $employee = Employee::findOrFail($id);
        $managers = Employee::all();
        return view('employees.edit', compact('employee','managers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            "name"=> "required|string|min:3|max:100",
            "manager_id"=> "nullable|integer"                   
        ]);
    
        $employee = Employee::findOrFail($id);
        $employee->update($data);
    
        return redirect()->route("employees.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
         $employee->delete();
         return redirect()->route('employees.index')->with('success','تم حذف الموظف بنجاح'); 
    }
}

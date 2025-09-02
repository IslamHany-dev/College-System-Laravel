<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;


class DoctorsController extends Controller
{
    public function create(){
        return view("doctors.create");
    }

    public function store(Request $request){  
        $data =  $request->validate([
            "name"=> "required|string|max:100",
            "age"=> "nullable|integer|min:18|max:120",
            "address"=> "required|string",
            "gender"=> "required",
            "salary"=> "required|integer|min:0"
        ]);    
        if($data["age"] == null){
            $data["age"] = 18;
        }  
        Doctor::create($data);
        return redirect()->route('doctors.index')->with('success','تم اضافة الدكتور بنجاح');
    }

    public function index(){
        $doctors = Doctor::all();
       return view('doctors.index')->with('doctors' , $doctors);
    }

    public function destroy($id){
        Doctor::find($id)->delete();

       return redirect()->route('doctors.index')->with('success','تم حذف الدكتور بنجاح');
    }

    public function edit($id){
        $doctors = Doctor::find($id);
        return view('doctors.edit',compact("doctors"));
    } 

    public function update($id, Request $request){
        $doctors = Doctor::find($id);
        $data = $request->validate([
            "name"=> "required|string|min:3|max:100",
            "age"=> "required|integer|min:18|max:120",
            "address"=> "required|string|min:3|max:100",
            "gender"=> "required",
            "salary"=> "nullable|integer|min:0"            
        ]);
        $data['salary'] = $data['salary']?? 0;
        $doctors->update($data);
        return redirect()->route('doctors.index');
    }

    public function show(){
        /**/
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {       
            $users = User::all();
            return view("users.index", compact("users"));        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {        
            return view("users.create");     
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'name' => trim($request->name),
            'email' => trim($request->email),
            'password' => trim($request->password)
        ]);

        $data =  $request->validate([
            "name" => "required|string|min:3|max:50|unique:users,name",
            "email" => "required|email|unique:users,email",
            "password" =>"required|min:8|confirmed"               
            ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route("users.index")->with('success','تم اضافة المستخدم بنجاح');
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
       $user = User::find($id);
       return view("users.edit", compact("user"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->merge([
            'name' => trim($request->name)                     
        ]);

        $data =  $request->validate([
            "name" => "required|string|min:3|max:50|unique:users,name,".$id                       
        ]);   

        $user = User::findOrFail($id);        
        $user->update($data);
        return redirect()->route("users.index");   

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route("users.index")->with('success','تم حذف المستخدم بنجاح');
    }
}

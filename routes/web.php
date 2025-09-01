<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DoctorsController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\StudentsCoursesController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', [HomeController::class, 'create'])->middleware('islogin')->name('home');

Route::get('/dashboard', [HomeController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
//Admin Routes
Route::middleware(['islogin','role'])->group(function () {
    Route::resource('doctors', DoctorsController::class);
    Route::resource('students', StudentsController::class);
    Route::resource('courses', CoursesController::class);
    Route::resource('employees', EmployeesController::class);
    Route::resource('departments', DepartmentsController::class);
    Route::resource('students_courses', StudentsCoursesController::class);
    Route::resource('users', UsersController::class);
});

// Subadmin routes
Route::middleware(['islogin','role'])->group(function () {
    Route::resource('doctors', DoctorsController::class);
    Route::resource('students', StudentsController::class);
    Route::resource('courses', CoursesController::class);
    Route::resource('employees', EmployeesController::class);
    Route::resource('departments', DepartmentsController::class);
    Route::resource('students_courses', StudentsCoursesController::class);
    Route::resource('users', UsersController::class);  
       
});

// User routes
Route::middleware(['islogin','role'])->group(function () {
    Route::resource('doctors', DoctorsController::class);
    Route::resource('students', StudentsController::class);
    Route::resource('courses', CoursesController::class);
    Route::resource('employees', EmployeesController::class);
    Route::resource('departments', DepartmentsController::class);
    Route::resource('students_courses', StudentsCoursesController::class);
    Route::resource('users', UsersController::class);
});


require __DIR__.'/auth.php';

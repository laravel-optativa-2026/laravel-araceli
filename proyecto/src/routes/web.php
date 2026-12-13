<?php

use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::view('/home', 'landing.index')-> name('home');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/services', 'landing.services')->name('services');

//4.1
use App\Http\Controllers\UserController;
//Route::get('/', [UserController::class, 'index'])->name('user.index');

//3
/*use App\Models\Note;
Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';*/

   /* use App\Models\Employee;
    
    Route::get('/crear-empleado', function () {
        $employee = new Employee();
        $employee->id = 67; 
        $employee->emp_firstname = 'kiki';
        $employee->emp_lastname = 'rockwell';
        $employee->emp_birth_date = '2004-05-15';
        $employee->emp_hire_date = '2026-12-11';
        $employee->salary = 32000;
        $employee->save();

        return 'Empleado creado :D';
    });*/

    Route::get('/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');

    use App\Http\Controllers\StudentController;
    Route::get('/students/by-id', [StudentController::class, 'byId'])->name('students.by-id');
    Route::get('/students/by-lastname', [StudentController::class, 'byLastName'])->name('students.by-lastname');
    Route::get('/students/filter-letter ', [StudentController::class, 'startsWith'])->name('students.filter-letter');
    Route::get('/students/filter-lastnames', [StudentController::class, 'inLastNames'])->name('students.filter-lastnames');
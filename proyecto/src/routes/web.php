<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/home', 'landing.index')-> name('home');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/services', 'landing.services')->name('services');


/*use App\Models\Note;
Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';*/

    use App\Models\Employee;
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
    });
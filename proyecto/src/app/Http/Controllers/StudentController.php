<?php 
namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller{

        public function index() {
           $students = Student::all();
          return view('students.index', ['students' => $students]);
        
    }
        public function byId(){
           $students = Student::orderBy('stu_id')->get();
           return view('students.index', ['students' => $students]);
        }
        public function byLastName(){
            $students = Student::orderBy('stu_lastname')
            ->orderBy('stu_firstname')
            ->get();
             return view('students.index', ['students' => $students]);
        }
        public function startsWith (){
            $students = Student::where('stu_firstname', 'LIKE', 'M%')->get();
             return view('students.index', ['students' => $students]);
        }
        public function inLastNames(){
            $students = Student::where('stu_lastname', 'LIKE', 'Gil')
                                    ->orWhere('stu_lastname', 'LIKE', 'Molina')
                                    ->orWhere('stu_lastname', 'LIKE', 'Ortega')
                                    ->get();
            return view('students.index', ['students' => $students]);

        }

    }


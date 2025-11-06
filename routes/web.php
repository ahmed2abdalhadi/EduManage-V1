<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Training_courseController;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', function () {
//     return view('home');
// })->name('home');


Route::get('/',[HomeController::class,'index'])->name('home');







// Route::get('/flights',[FlightController::class,'index'])->name('flights');

Route::resource('/flights',FlightController::class);
//  a href -> get
// Route::get('/flightsforceDelete/{id}',[FlightController::class,'flightsforceDelete'])->name('flightsforceDelete');

// form -> delete
Route::delete('/flightsforceDelete/{id}',[FlightController::class,'flightsforceDelete'])->name('flightsforceDelete');
Route::get('/flightsRestore/{id}',[FlightController::class,'flightsRestore'])->name('flightsRestore');
// resource   في حالته  الحذف مع فورم
// -------------------------------------------------------------------------



// Country
Route::get('/Country',[CountryController::class,'index'])->name('Country');
Route::get('/createCountry',[CountryController::class,'create'])->name('createCountry');
Route::post('/storeCountry',[CountryController::class,'store'])->name('storeCountry');
Route::get('/editCountry/{id}',[CountryController::class,'edit'])->name('editCountry');
Route::put('/updateCountry/{id}',[CountryController::class,'update'])->name('updateCountry');
// Route::post('/updateCountry/{id}',[CountryController::class,'update'])->name('updateCountry');
Route::get('/destroyCountry/{id}',[CountryController::class,'destroy'])->name('destroyCountry');



// ------------------------------------------------------------------
// courses

Route::get('/courses',[CoursesController::class,'index'])->name('courses.index');
// Route::get('/courses',[CoursesController::class,'index'])->middleware('PoliceMan')->name('courses.index');
Route::get('/courses_create',[CoursesController::class,'create'])->name('courses.create');
Route::post('/courses_store',[CoursesController::class,'store'])->name('courses.store');
Route::get('/courses_edit/{id}',[CoursesController::class,'edit'])->name('courses.edit');
Route::post('/courses_update/{id}',[CoursesController::class,'update'])->name('courses.update');
Route::get('/courses_destroy/{id}',[CoursesController::class,'destroy'])->name('courses.destroy');







// students - lang

Route::get('ar', function () {
session()->put('locale','ar');
  return redirect()->back();
})->name('ar');

Route::get('en', function () {
session()->put('locale','en');
  return redirect()->back();
})->name('en');





// students

Route::get('/students',[StudentController::class,'index'])->name('students.index');
Route::get('/students_create',[StudentController::class,'create'])->name('students.create');
Route::post('/students_store',[StudentController::class,'store'])->name('students.store');
Route::get('/students_edit/{id}',[StudentController::class,'edit'])->name('students.edit');
Route::post('/students_update/{id}',[StudentController::class,'update'])->name('students.update');
Route::get('/students_destroy/{id}',[StudentController::class,'destroy'])->name('students.destroy');


// دالة البحث
Route::post('/students_ajax_search',[StudentController::class,'students_ajax_search'])->name('students.ajax_search');

// training

Route::get('/training',[Training_courseController::class,'index'])->name('training.index');
Route::get('/training_create',[Training_courseController::class,'create'])->name('training.create');
Route::post('/training_store',[Training_courseController::class,'store'])->name('training.store');
Route::get('/training_edit/{id}',[Training_courseController::class,'edit'])->name('training.edit');
Route::post('/training_update/{id}',[Training_courseController::class,'update'])->name('training.update');
Route::get('/training_destroy/{id}',[Training_courseController::class,'destroy'])->name('training.destroy');


Route::get('/training_details/{id}',[Training_courseController::class,'details'])->name('training.details');



Route::get('/training_add_student/{id}',[Training_courseController::class,'training_add_student'])->name('training.add_student');

Route::post('/training_do_add_student/{id}',[Training_courseController::class,'training_do_add_student'])->name('training.do_add_student');

Route::get('/training_delete_from_student/{id}',[Training_courseController::class,'training_delete_from_student'])->name('training.delete_from_student');

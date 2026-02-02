<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\CourseTeacherController;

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

Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('courses', CourseController::class);

// Student-Course Enrollment



// Enrollment CRUD
Route::get('/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');

Route::get('/enrollments/create', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

Route::post('/enrollments', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');

Route::get('/enrollments/{student}/{course}/edit', [EnrollmentController::class, 'edit'])
    ->name('enrollments.edit');

Route::put('/enrollments/{student}/{course}', [EnrollmentController::class, 'update'])
    ->name('enrollments.update');

Route::delete('/enrollments/{student}/{course}', [EnrollmentController::class, 'destroy'])
    ->name('enrollments.destroy');


// Course-Teacher
Route::get('/course-teacher', [CourseTeacherController::class, 'index'])->name('course_teacher.index');
Route::get('/course-teacher/create', [CourseTeacherController::class, 'create'])->name('course_teacher.create');

Route::post('/course-teacher', [CourseTeacherController::class,'store'])->name('course_teacher.store');
Route::get('/course-teacher/{course}/{teacher}/edit',[CourseTeacherController::class, 'edit'])->name('course_teacher.edit');

Route::put('/course-teacher/{course}/{teacher}',
    [CourseTeacherController::class, 'update'])
    ->name('course_teacher.update');

Route::delete('/course-teacher/{course}/{teacher}', [CourseTeacherController::class,'destroy'])->name('course_teacher.destroy');


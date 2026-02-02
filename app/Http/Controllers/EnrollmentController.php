<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

class EnrollmentController extends Controller
{
    // List all enrollments
    public function index()
    {
        $students = Student::with('courses')->get();
        return view('enrollments.index', compact('students'));
    }

    // Show form to enroll a student
    public function create()
    {
        $students = Student::all();
        $courses  = Course::all();
        return view('enrollments.create', compact('students','courses'));
    }

    // Store a new enrollment
    public function store(Request $request)
    {
        $request->validate([
            'student_id'=>'required|exists:students,id',
            'course_ids'=>'required|array|exists:courses,id',
            'enrolled_date'=>'required|date'
        ]);

        $student = Student::findOrFail($request->student_id);
        $student->courses()->sync($request->course_ids);

        return redirect()
        ->route('enrollments.index')
        ->with('success','Student enrolled successfully.');
    }

    // Show form to edit an enrollment
    public function edit($student_id, $course_id)
    {
        $student = Student::findOrFail($student_id);
        $course  = Course::findOrFail($course_id);
        return view('enrollments.edit', compact('student', 'course'));
    }

    // Update enrollment
    public function update(Request $request, $student_id, $course_id)
    {
        $request->validate([
            'enrolled_date' => 'required|date',
        ]);

        $student = Student::findOrFail($student_id);

        $student->courses()->updateExistingPivot($course_id, [
            'enrolled_date' => $request->enrolled_date,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

     // Remove an enrollment
    public function destroy($student_id, $course_id)
    {
        $student = Student::find($student_id);
        $student->courses()->detach($course_id);
        return redirect()->route('enrollments.index')->with('success','Enrollment removed successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Teacher;

class CourseTeacherController extends Controller
{
    public function index()
{
    $courses = Course::with('teachers')->get();
    return view('course_teacher.index', compact('courses'));
}
public function create()
{
    $courses  = Course::all();
    $teachers = Teacher::all();

    return view('course_teacher.create',
        compact('courses','teachers'));
}

    public function store(Request $request)
    {
        $request->validate([
            'course_id'=>'required|exists:courses,id',
            'teacher_id'=>'required|exists:teachers,id'
        ]);

        $course = Course::find($request->course_id);
        $course->teachers()->attach($request->teacher_id);

        return redirect()
        ->route('course_teacher.index')
        ->with('success', 'Teacher assigned successfully.');
    }

    public function edit($course_id, $teacher_id)
{
    $course = Course::findOrFail($course_id);
    $teacher = Teacher::findOrFail($teacher_id);
    $teachers = Teacher::all();

    return view('course_teacher.edit',
        compact('course','teacher','teachers'));
}

public function update(Request $request, $course_id, $teacher_id)
{
    $request->validate([
        'teacher_id' => 'required|exists:teachers,id',
    ]);

    $course = Course::findOrFail($course_id);

    // remove old teacher
    $course->teachers()->detach($teacher_id);

    // attach new teacher
    $course->teachers()->attach($request->teacher_id);

    return redirect()
        ->route('course_teacher.index')
        ->with('success', 'Teacher updated successfully.');
}

    public function destroy($course_id, $teacher_id)
    {
        $course = Course::findOrFail($course_id);
        $course->teachers()->detach($teacher_id);

        return redirect()->back()->with('success','Teacher removed from course.');
    }
}

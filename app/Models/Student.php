<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email', 'phone'];

    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'student_course',     // pivot table name
            'student_id',     // foreign key enrolments
            'course_id' // related key in enrolments
            )->withPivot('enrolled_date');
    }
}

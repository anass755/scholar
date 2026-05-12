<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'subjects';

    protected $fillable = [
        'name',
        'code',
        'applicable_classes',
    ];

    protected $casts = [
        'applicable_classes' => 'array',
    ];

    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubject::class, 'subject_id');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class, 'subject_id');
    }

    public function substituteAssignments()
    {
        return $this->hasMany(SubstituteAssignment::class, 'subject_id');
    }
}

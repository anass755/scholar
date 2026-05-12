<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubstituteAssignment extends Model
{
    use HasFactory;

    protected $table = 'substitute_assignments';

    protected $fillable = [
        'original_teacher_id',
        'substitute_teacher_id',
        'class_id',
        'division',
        'subject_id',
        'date',
        'period',
        'reason',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function originalTeacher()
    {
        return $this->belongsTo(User::class, 'original_teacher_id');
    }

    public function substituteTeacher()
    {
        return $this->belongsTo(User::class, 'substitute_teacher_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}

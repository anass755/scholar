<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'photo',
        'fcm_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubject::class, 'teacher_id');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class, 'teacher_id');
    }

    public function markedAttendance()
    {
        return $this->hasMany(Attendance::class, 'marked_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function freePeriods()
    {
        return $this->hasMany(FreePeriod::class, 'teacher_id');
    }

    public function originalSubstitutes()
    {
        return $this->hasMany(SubstituteAssignment::class, 'original_teacher_id');
    }

    public function substituteAssignments()
    {
        return $this->hasMany(SubstituteAssignment::class, 'substitute_teacher_id');
    }

    // Scopes
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeTeacher($query)
    {
        return $query->where('role', 'teacher');
    }

    public function scopeSubstitute($query)
    {
        return $query->where('role', 'substitute');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'avatar', 'role', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // === Role Helpers ===
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }
    public function isOrangtua(): bool
    {
        return $this->role === 'orangtua';
    }
    public function isAlumni(): bool
    {
        return $this->role === 'alumni';
    }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
                'admin' => 'admin.dashboard',
                'guru' => 'teacher.dashboard',
                'siswa' => 'student.dashboard',
                'orangtua' => 'parent.dashboard',
                default => 'home',
            };
    }

    // === Relationships ===
    public function classStudents()
    {
        return $this->hasMany(ClassStudent::class);
    }
    public function currentClassroom()
    {
        return $this->hasOneThrough(
            Classroom::class ,
            ClassStudent::class ,
            'user_id', 'id', 'id', 'classroom_id'
        )->whereHas('academicYear', fn($q) => $q->where('is_active', true));
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
    public function teacherSubjects()
    {
        return $this->hasMany(SubjectTeacher::class);
    }
    public function homeroomClassrooms()
    {
        return $this->hasMany(Classroom::class , 'homeroom_teacher_id');
    }
    public function counselingRecords()
    {
        return $this->hasMany(CounselingRecord::class);
    }
    public function achievements()
    {
        return $this->hasMany(StudentAchievement::class);
    }
    public function violations()
    {
        return $this->hasMany(StudentViolation::class);
    }
    public function extracurriculars()
    {
        return $this->belongsToMany(Extracurricular::class , 'extracurricular_members')->withPivot('role', 'academic_year_id');
    }

    // Parent -> Children relationship (via school_settings or a dedicated table - simplified)
    public function children()
    {
        return $this->belongsToMany(User::class , 'parent_student', 'parent_id', 'student_id');
    }
    public function parents()
    {
        return $this->belongsToMany(User::class , 'parent_student', 'student_id', 'parent_id');
    }
}

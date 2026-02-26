<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $fillable = ['name', 'department_id', 'academic_year_id', 'grade_level', 'homeroom_teacher_id', 'capacity'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
    public function homeroomTeacher()
    {
        return $this->belongsTo(User::class , 'homeroom_teacher_id');
    }
    public function students()
    {
        return $this->belongsToMany(User::class , 'class_students')->withPivot('student_number');
    }
    public function classStudents()
    {
        return $this->hasMany(ClassStudent::class);
    }
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}

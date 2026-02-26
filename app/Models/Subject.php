<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'department_id', 'grade_level', 'type', 'credit_hours', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function teachers()
    {
        return $this->belongsToMany(User::class , 'subject_teachers')->withPivot('classroom_id', 'academic_year_id');
    }
    public function subjectTeachers()
    {
        return $this->hasMany(SubjectTeacher::class);
    }
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function materials()
    {
        return $this->hasMany(Material::class);
    }
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}

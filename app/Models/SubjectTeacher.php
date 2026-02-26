<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SubjectTeacher extends Model
{
    protected $fillable = ['subject_id', 'user_id', 'classroom_id', 'academic_year_id'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function teacher()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}

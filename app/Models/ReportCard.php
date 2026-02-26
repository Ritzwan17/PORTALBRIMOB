<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReportCard extends Model
{
    protected $fillable = ['user_id', 'classroom_id', 'semester_id', 'ranking', 'teacher_notes', 'principal_notes', 'status'];

    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}

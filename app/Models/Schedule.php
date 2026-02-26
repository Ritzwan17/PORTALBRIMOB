<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['classroom_id', 'subject_id', 'user_id', 'academic_year_id', 'day', 'start_time', 'end_time', 'room'];
    protected $casts = ['start_time' => 'datetime:H:i', 'end_time' => 'datetime:H:i'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function teacher()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}

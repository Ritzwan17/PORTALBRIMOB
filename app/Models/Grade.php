<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['user_id', 'subject_id', 'classroom_id', 'semester_id', 'type', 'title', 'score', 'max_score', 'notes', 'graded_by'];
    protected $casts = ['score' => 'decimal:2', 'max_score' => 'decimal:2'];

    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
    public function grader()
    {
        return $this->belongsTo(User::class , 'graded_by');
    }
}

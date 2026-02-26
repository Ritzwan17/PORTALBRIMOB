<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['user_id', 'classroom_id', 'subject_id', 'schedule_id', 'date', 'status', 'notes', 'recorded_by'];
    protected $casts = ['date' => 'date'];

    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
    public function recorder()
    {
        return $this->belongsTo(User::class , 'recorded_by');
    }
}

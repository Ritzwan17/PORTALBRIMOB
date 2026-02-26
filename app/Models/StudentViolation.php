<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentViolation extends Model
{
    protected $fillable = ['user_id', 'violation', 'description', 'severity', 'points', 'action_taken', 'reported_by', 'date'];
    protected $casts = ['date' => 'date'];
    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function reporter()
    {
        return $this->belongsTo(User::class , 'reported_by');
    }
}

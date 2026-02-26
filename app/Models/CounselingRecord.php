<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CounselingRecord extends Model
{
    protected $fillable = ['user_id', 'counselor_id', 'type', 'subject', 'description', 'action_taken', 'follow_up', 'status', 'scheduled_at', 'is_confidential'];
    protected $casts = ['scheduled_at' => 'datetime', 'is_confidential' => 'boolean'];

    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function counselor()
    {
        return $this->belongsTo(User::class , 'counselor_id');
    }
}

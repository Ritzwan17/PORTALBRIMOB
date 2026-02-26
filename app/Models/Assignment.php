<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['subject_id', 'classroom_id', 'user_id', 'title', 'description', 'attachment', 'due_date', 'max_score', 'status'];
    protected $casts = ['due_date' => 'datetime', 'max_score' => 'decimal:2'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function teacher()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function isOverdue(): bool
    {
        return now()->gt($this->due_date);
    }
}

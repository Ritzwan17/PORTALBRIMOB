<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    protected $fillable = ['assignment_id', 'user_id', 'file_path', 'content', 'score', 'feedback', 'status', 'submitted_at', 'graded_at'];
    protected $casts = ['score' => 'decimal:2', 'submitted_at' => 'datetime', 'graded_at' => 'datetime'];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
}

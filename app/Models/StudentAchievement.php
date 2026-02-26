<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudentAchievement extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'level', 'type', 'date', 'certificate'];
    protected $casts = ['date' => 'date'];
    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
}

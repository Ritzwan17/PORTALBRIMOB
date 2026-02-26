<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ClassStudent extends Model
{
    protected $fillable = ['classroom_id', 'user_id', 'student_number'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

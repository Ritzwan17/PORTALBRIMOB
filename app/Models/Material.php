<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['subject_id', 'classroom_id', 'user_id', 'title', 'description', 'file_path', 'file_type', 'file_size', 'external_link'];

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
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'code', 'description', 'curriculum', 'career_prospects', 'image', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}

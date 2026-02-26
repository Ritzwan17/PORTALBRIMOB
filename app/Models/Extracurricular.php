<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = ['name', 'description', 'image', 'advisor_id', 'schedule', 'location', 'max_members', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function advisor()
    {
        return $this->belongsTo(User::class , 'advisor_id');
    }
    public function members()
    {
        return $this->belongsToMany(User::class , 'extracurricular_members')->withPivot('role', 'academic_year_id');
    }
}

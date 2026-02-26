<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'content', 'target', 'priority', 'user_id', 'start_date', 'end_date', 'is_active'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];

    public function author()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('start_date', '<=', now());
    }
}

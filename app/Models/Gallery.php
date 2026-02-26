<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'description', 'file_path', 'type', 'category', 'sort_order', 'is_active', 'user_id'];
    protected $casts = ['is_active' => 'boolean'];
    public function uploader()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
}

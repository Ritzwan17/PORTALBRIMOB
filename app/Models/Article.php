<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'image', 'category', 'status', 'is_featured', 'user_id', 'published_at', 'views'];
    protected $casts = ['published_at' => 'datetime', 'is_featured' => 'boolean'];

    protected static function booted()
    {
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title) . '-' . Str::random(5);
            }
        });
    }

    public function author()
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
    public function scopeBerita($query)
    {
        return $query->where('category', 'berita');
    }
    public function scopePengumuman($query)
    {
        return $query->where('category', 'pengumuman');
    }
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}

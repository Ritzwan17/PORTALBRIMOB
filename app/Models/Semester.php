<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = ['academic_year_id', 'semester', 'start_date', 'end_date', 'is_active'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public static function active()
    {
        return static::where('is_active', true)->first();
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FeeType extends Model
{
    protected $fillable = ['name', 'amount', 'description', 'academic_year_id', 'is_active'];
    protected $casts = ['amount' => 'decimal:2', 'is_active' => 'boolean'];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}

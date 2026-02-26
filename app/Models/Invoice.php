<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'user_id', 'fee_type_id', 'amount', 'month', 'year', 'due_date', 'status'];
    protected $casts = ['amount' => 'decimal:2', 'due_date' => 'date'];

    public function student()
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function totalPaid()
    {
        return $this->payments()->where('status', 'verified')->sum('amount');
    }
}

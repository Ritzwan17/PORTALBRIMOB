<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['payment_number', 'invoice_id', 'user_id', 'amount', 'method', 'proof_file', 'notes', 'status', 'verified_by', 'verified_at'];
    protected $casts = ['amount' => 'decimal:2', 'verified_at' => 'datetime'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function verifier()
    {
        return $this->belongsTo(User::class , 'verified_by');
    }
}

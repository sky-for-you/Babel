<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnReceipt extends Model
{
    protected $table = 'return_receipts';
    protected $fillable = [
        'return_code',
        'borrowing_id',
        'user_id',
        'return_date',
        'note'
    ];
    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class, 'borrowing_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function details()
    {
        return $this->hasMany(ReturnDetail::class, 'return_receipt_id');
    }
}
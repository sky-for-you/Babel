<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnDetail extends Model
{
    protected $table = 'return_details';
    protected $fillable = [
        'return_receipt_id',
        'borrowing_id',
        'borrowing_detail_id',
        'quantity_returned',
        'book_condition',
        'note'
    ];
    public function receipt()
    {
        return $this->belongsTo(ReturnReceipt::class, 'return_receipt_id');
    }
    public function borrowingDetail()
    {
        return $this->belongsTo(BorrowingDetail::class, 'borrowing_detail_id');
    }
}
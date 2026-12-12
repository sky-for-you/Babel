<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingDetail extends Model
{
    protected $table = 'borrowing_details';
    protected $fillable = [
        'borrowing_id',
        'book_id',
        'quantity'
    ];
    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class, 'borrowing_id');
    }
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
    public function returnDetails()
    {
        return $this->hasMany(ReturnDetail::class, 'borrowing_detail_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $table = 'borrowings';
    protected $fillable = [
        'borrowing_code',
        'reader_id',
        'user_id',
        'borrow_date',
        'due_date',
        'status',
        'note'
    ];
    public function reader()
    {
        return $this->belongsTo(Reader::class, 'reader_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function details()
    {
        return $this->hasMany(BorrowingDetail::class, 'borrowing_id');
    }
    public function returnReceipts()
    {
        return $this->hasMany(ReturnReceipt::class, 'borrowing_id');
    }
}
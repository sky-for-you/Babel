<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reader extends Model
{
    protected $table = 'readers';
    protected $fillable = [
        'reader_code',
        'reader_name',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'address',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'reader_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Publisher extends Model
{
    protected $table = 'publishers';
    protected $fillable = [
        'publisher_name',
        'address',
        'phone',
        'email'
    ];
    public function books()
    {
        return $this->hasMany(Book::class, 'publisher_id');
    }
}
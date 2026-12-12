<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';
    protected $fillable = [
        'author_name',
        'description',
    ];

    public function books()
    {
        return $this->hasMany(Book::class, 'author_id');
    }
}

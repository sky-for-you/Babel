<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'author_id',
        'publisher_id',
        'is_self_published',
        'isbn',
        'book_name',
        'published_date',        
        'total_quantity',
        'available_quantity',
        'description',
        'pdf_file',
        'cover_image',
    ];

    protected $casts = [
        'published_date' => 'date',  
        'total_quantity' => 'integer',
        'available_quantity' => 'integer',
        'is_self_published' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function borrowingDetails()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function getPublisherLabelAttribute(): string
    {
        if ($this->is_self_published) {
            return 'Tự xuất bản';
        }
        return $this->publisher->publisher_name ?? 'Chưa xác định';
    }
}
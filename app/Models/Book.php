<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id', 'status', 'borrower_name', 'borrowed_at'];
    protected $casts = [
    'borrowed_at' => 'date',
];

// Due date = 7 days after borrowing
public function getDueDateAttribute()
{
    return $this->borrowed_at ? $this->borrowed_at->copy()->addDays(7) : null;
}

// Overdue = borrowed and the due date is before today
public function getIsOverdueAttribute()
{
    return $this->status === 'borrowed'
        && $this->due_date
        && $this->due_date->lt(today());
}

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

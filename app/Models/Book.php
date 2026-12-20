<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    /** The loan that currently has this book out (if any). */
    public function activeLoan()
    {
        return $this->hasOne(Loan::class)->whereNull('returned_at');
    }

    public function isAvailable(): bool
    {
        return $this->activeLoan === null;
    }
}

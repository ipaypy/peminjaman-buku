<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'loan_date',
        'return_date',
        'due_date',
        'penalty',
    ];

    public function books(){
        return $this->belongsToMany(Book::class, 'loan_book');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    use HasFactory;
    protected $fillable = [
    'judul',
    'isbn',
    'penulis',
    'penerbit',
    'category',
    'cover',
    'status'
    ];

    public function loan(){
        return $this->belongsToMany(Loan::class, 'loan_book');
    }
}

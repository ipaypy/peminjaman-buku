<?php

namespace App\Http\Controllers;
use App\models\Book;
use Illuminate\Http\Request;
use App\Http\Resources\BookResource;
class BookController extends Controller
{
    public function index(){
        return BookResource::collection(Book::all());
    }
}

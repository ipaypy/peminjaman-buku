<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/books', [BookController::class, 'index']);

// auth
Route::post('/auth/register',[AuthController::class, 'register']);
Route::post('/auth/login',[AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/auth/logout', [AuthController::class, 'logout']);
Route::middleware('auth:sanctum')->get('/my-loans', [LoanController::class, 'getUserLoans']);
// loans

Route::post('/create/loan', [LoanController::class, 'store']);
Route::post('/return/loan/{id}', [LoanController::class, 'returnLoan']);
// Route::get('/loans/user/{user_id}', [LoanController::class, 'getUserLoans']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

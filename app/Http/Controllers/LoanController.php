<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'user_id' => 'required|exists:users,id',
            'book_ids' => 'required|array',
            'book_ids.*' => 'exists:books,id',
            'loan_date' => 'required|date',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $loan_date = Carbon::parse($request->loan_date);
        $due_date = $loan_date->copy()->addWeek();



        $loan = Loan::create([
            'user_id' => $request->user_id,
            'loan_date' => $loan_date,
            'due_date' => $due_date,
        ]);

        $loan->books()->attach($request->book_ids);

        Book::whereIn('id', $request->book_ids)->update(['status' => 'dipinjam']);


        return response()->json([
            "status" => "success",
            "message" => "Loan created successfully",
            "data" => $loan->load('books')
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function returnLoan($id)
    {
        $loan = Loan::with('books')->find($id);
        if (!$loan) {
            return response()->json([
                "status" => "error",
                "message" => "Loan not found"
            ], 404);
        }

        if($loan->return_date){
            return response()->json([
                "status" => "success",
                "message" => "Book returned",
                "data" => $loan
            ], 200);
        }


        $returnDate = now();
        $loan->return_date = $returnDate->format('Y-m-d');
        $bookIds = $loan->books->pluck('id');
        Book::whereIn('id', $bookIds)->update(['status' => 'tersedia']);

        // check late return
        $status = $returnDate->gt($loan->due_date) ? "late" : "on time";

        if ($status === "late"){
            $daysLate = $returnDate->diffInDays(Carbon::parse($loan->due_date));
            $loan->penalty = $daysLate * 2500; // assuming 500 is the penalty per day
        }

        $loan->Save();

        return response()->json([
            'status' => 'success',
            'message' => 'Book returned successfully',
            'data' => [
                'loan_id' => $loan->id,
                'user_id' => $loan->user_id,
                'book_ids' => $bookIds,
                'loan_date' => $loan->loan_date,
                'due_date' => $loan->due_date,
                'return_date' => $loan->return_date,
                'status' => $status
            ]
        ]);
    }

    public function getUserLoans(Request $request){

        $userId = $request->user()->id;

        $loans = Loan::with('books')->where('user_id', $userId)->get();

        $data = $loans->map(function($loan){
            $activeBooks = $loan->books->filter(function($book){
                // ambil buku yang statusnya 'dipinjam'
                return $book->status === 'dipinjam';
            })->values(); // reset index array

            return [
                'id' => $loan->id,
                'books' => $activeBooks,
                'loan_date' => $loan->loan_date,
                'due_date' => $loan->due_date,
                'return_date' => $loan->return_date,
                'penalty' => $loan->penalty,
            ];
        
        })->filter(function($loan){
            // hanya kembalikan loan yang masih ada buku yang dipinjam
            return $loan['books']->isNotEmpty();
        })->values(); // reset index array

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Loan $loan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        //
    }
}

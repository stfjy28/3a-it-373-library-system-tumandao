<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = Borrowing::with(['book', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->where('borrower_name', 'like', "%{$search}%")
                      ->orWhereHas('book', fn ($b) => $b->where('title', 'like', "%{$search}%"));
            })
            ->latest('borrowed_at')
            ->paginate(15)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }
}
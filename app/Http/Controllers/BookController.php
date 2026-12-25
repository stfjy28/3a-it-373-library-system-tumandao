<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Models\Category;
use App\Models\Borrowing;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $overdueDate = today()->subDays(7);

        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
                });
            })
            // FUNCTION: Filter by status
            ->when($request->status === 'available', fn ($q) => $q->where('status', 'available'))
            ->when($request->status === 'borrowed', fn ($q) => $q->where('status', 'borrowed'))
            ->when($request->status === 'overdue', fn ($q) => $q->where('status', 'borrowed')
                                                                ->whereDate('borrowed_at', '<', $overdueDate))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // FUNCTION: Dashboard counts
        $stats = [
            'total'     => Book::count(),
            'available' => Book::where('status', 'available')->count(),
            'borrowed'  => Book::where('status', 'borrowed')->count(),
            'overdue'   => Book::where('status', 'borrowed')
                               ->whereDate('borrowed_at', '<', $overdueDate)->count(),
        ];

        return view('books.index', compact('books', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }

    // FUNCTION 2: Borrow
    public function borrow(Request $request, Book $book)
    {
        $request->validate([
            'borrower_name' => 'required|string|max:100',
        ]);

        if ($book->status === 'borrowed') {
            return back()->with('error', 'This book is already borrowed.');
        }

        $book->update([
            'status' => 'borrowed',
            'borrower_name' => $request->borrower_name,
            'borrowed_at' => now(),
        ]);

        // history record
        Borrowing::create([
            'book_id'       => $book->id,
            'user_id'       => auth()->id(),
            'borrower_name' => $request->borrower_name,
            'borrowed_at'   => now(),
            'due_at'        => now()->addDays(7)->toDateString(),
        ]);

        return back()->with('success', 'Book borrowed successfully!');
    }

    // FUNCTION 3: Return
    public function returnBook(Book $book)
    {
        // close the open history record, if there is one
        Borrowing::where('book_id', $book->id)
            ->whereNull('returned_at')
            ->latest('borrowed_at')
            ->first()
            ?->update(['returned_at' => now()]);

        $book->update([
            'status' => 'available',
            'borrower_name' => null,
            'borrowed_at' => null,
        ]);

        return back()->with('success', 'Book returned. Thank you!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    // Display all books with search and status filtering
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Book::class);

        $libraryName = 'Library Management System';

        $search = $request->input('search');
        $status = $request->input('status');

        $books = Book::query();

        if ($status && $status !== 'all') {
            $books->where('status', $status);
        }

        if ($search) {
            $books->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $books->paginate(3)->withQueryString();

        $totalBooks = $books->total();

        return view('Books.index', compact(
            'libraryName',
            'totalBooks',
            'books'
        ));
    }

    // Display a single book
    public function show($id)
    {
        $book = Book::findOrFail($id);

        Gate::authorize('view', $book);

        $members = Member::all();

        return view('Books.show', compact('book', 'members'));
    }

    // Show book creation form
    public function create()
    {
        Gate::authorize('create', Book::class);

        $members = Member::all();

        return view('Books.create', compact('members'));
    }

    // Store a new book
    public function store(StoreBookRequest $request)
    {
        Gate::authorize('create', Book::class);

        $validatedData = $request->validated();

        Book::create([
            'title' => $validatedData['title'],
            'author' => $validatedData['author'],
            'status' => 'available',
            'member_id' => null,
        ]);

        return redirect('/books')->with(
            'success',
            'Book created successfully'
        );
    }

    // Show book edit form
    public function edit($id)
    {
        $book = Book::findOrFail($id);

        Gate::authorize('update', $book);

        return view('Books.edit', compact('book'));
    }

    // Update a book
    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::findOrFail($id);

        Gate::authorize('update', $book);

        $validatedData = $request->validated();

        $book->update($validatedData);

        return redirect('/books')->with(
            'success',
            'Book updated successfully!'
        );
    }

    // Delete a book while preserving borrowing history
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        Gate::authorize('delete', $book);

        if ($book->borrowings()->exists()) {
            return redirect()->back()->with(
                'error',
                'This book cannot be deleted because it has borrowing history.'
            );
        }

        $book->delete();

        return redirect('/books')->with(
            'success',
            'Book deleted successfully!'
        );
    }

    // Borrow a book
    public function borrow(Request $request, $id)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
        ]);

        $result = DB::transaction(function () use ($validated, $id) {

            $book = Book::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->status !== 'available') {
                return false;
            }

            $now = now();

            // Create permanent borrowing history
            Borrowing::create([
                'book_id' => $book->id,
                'member_id' => $validated['member_id'],
                'borrowed_at' => $now,
            ]);

            // Update current book status
            $book->update([
                'member_id' => $validated['member_id'],
                'status' => 'borrowed',
                'borrowed_at' => $now,
            ]);

            return true;
        });

        if (!$result) {
            return redirect()->back()->with(
                'error',
                'This book is not available for borrowing.'
            );
        }

        return redirect()->back()->with(
            'success',
            'Book borrowed successfully!'
        );
    }

    // Return a book
    public function return(Request $request, $id)
    {
        $result = DB::transaction(function () use ($id) {

            $book = Book::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->status !== 'borrowed') {
                return false;
            }

            // Find the active borrowing record
            $borrowing = $book->borrowings()
                ->whereNull('returned_at')
                ->latest('borrowed_at')
                ->first();

            if (!$borrowing) {
                return false;
            }

            // Record return date
            $borrowing->update([
                'returned_at' => now(),
            ]);

            // Reset current book status
            $book->update([
                'member_id' => null,
                'status' => 'available',
                'borrowed_at' => null,
            ]);

            return true;
        });

        if (!$result) {
            return redirect()->back()->with(
                'error',
                'This book is not currently borrowed or its borrowing record is missing.'
            );
        }

        return redirect()->back()->with(
            'success',
            'Book returned successfully!'
        );
    }

    // Display borrowing history
    public function history()
    {
        $borrowings = Borrowing::with(['book', 'member'])
            ->latest('borrowed_at')
            ->paginate(3);

        return view('borrowings.history', compact('borrowings'));
    }
}

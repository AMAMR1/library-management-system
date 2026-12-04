<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        



        // 1. Gather counts using Eloquent queries
        $totalBooks = Book::count();
        $availableBooks = Book::where('status', 'available')->count();
        $borrowedBooksCount = Book::where('status', 'borrowed')->count();
        $totalMembers = Member::count();

        // 2. Fetch all borrowed books with their member relationship eager loaded
        $borrowedBooks = Book::with('member')
            ->where('status', 'borrowed')
            ->get();

        // 3. Pass data to the dashboard view
        return view('dashboard', compact(
            'totalBooks',
            'availableBooks',
            'borrowedBooksCount',
            'totalMembers',
            'borrowedBooks'
        ));
    }
}
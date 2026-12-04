@extends('layouts.app')
@include('partials.navbar')
@section('content')
    <!-- Search & Filter Form -->
    <form action="{{ route('books.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search by titile or Author"
            value="{{ request('search') }}"
        >
        <button type="submit">Submit</button>

        <!-- Filter Select -->
        <select name="status">
            <option value="all">All Books</option>
            <option value="available">Available Books</option>
            <option value="borrowed">Borrowed Books</option>
        </select>
        <button type="submit">Filter</button>

        <!-- Clear Button  -->
         <a href="{{ route('books.index') }}"> CLear </a>
    </form>

    <!-- Library Header & Availability Summary -->
    <h1>{{ $libraryName }}</h1>
    <p>Total Books : {{ $totalBooks }}</p>
    <p>Welcome to the library.</p>

    @if ($totalBooks > 0)
        <p>Library have books available</p>
    @else
        <p>Library is currently out of Books</p>
    @endif

    @if (session('success'))
        <div style="padding: 10px; background-color: #d1fae5; color: #065f46; border-radius: 6px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @can('create', App\Models\Book::class)
        <a href="{{ route('books.create') }}">Add a new Book</a>
    @endcan


    <p>
    Showing {{ $books->firstItem() ?? 0 }}
    to {{ $books->lastItem() ?? 0 }}
    of {{ $books->total() }} books
</p>

    <!-- Books List -->
    <h2>Library Books</h2>
@if($books->count() > 0 )
@if (session('error'))
    <div style="padding: 10px; background: #fee2e2; color: #991b1b; border-radius: 6px; margin-bottom: 15px;">
        {{ session('error') }}
    </div>
@endif


    @foreach ($books as $book)
        <x-book-card
            :title="$book->title"
            :author="$book->author"
            :status="$book->status"
            
        />

        <a href="{{ route('books.show', $book->id) }}">View Details</a>

        @can('update', $book)
            <a href="{{ route('books.edit', $book->id) }}">Edit Details</a>
        @endcan

        @can('delete', $book)
            <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure you want to delete this book?')">
                    Delete
                </button>
            </form>
        @endcan
        
    @endforeach
@else
    <p> No Books Found </p>
@endif 


    <!-- Pagination -->
    {{ $books->links() }}
@endsection
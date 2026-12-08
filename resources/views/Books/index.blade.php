@extends('layouts.app')

@section('content')
    <div class="page-toolbar">
        <div>
            <h2 class="page-title">{{ $libraryName }}</h2>
            <p class="page-description">
                {{ $totalBooks }} {{ \Illuminate\Support\Str::plural('book', $totalBooks) }} in the catalog.
                @if ($totalBooks > 0)
                    The library has books available to manage.
                @else
                    The library is currently out of books.
                @endif
            </p>
        </div>

        @can('create', App\Models\Book::class)
            <a class="btn btn-primary" href="{{ route('books.create') }}">Add book</a>
        @endcan
    </div>

    <div class="stack">
        @include('partials.alerts')

        <form class="toolbar" action="{{ route('books.index') }}" method="GET">
            <div class="toolbar-search">
                <label class="sr-only" for="search">Search by title or author</label>
                <input
                    id="search"
                    class="form-control"
                    type="search"
                    name="search"
                    placeholder="Search by title or author"
                    value="{{ request('search') }}"
                >
            </div>

            <div class="toolbar-filter">
                <label class="sr-only" for="status">Filter by status</label>
                <select id="status" class="form-control" name="status">
                    <option value="all" @selected(request('status', 'all') === 'all')>All books</option>
                    <option value="available" @selected(request('status') === 'available')>Available</option>
                    <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
                </select>
            </div>

            <button class="btn btn-secondary" type="submit">Search</button>

            @if (request()->filled('search') || (request()->filled('status') && request('status') !== 'all'))
                <a class="btn btn-outline" href="{{ route('books.index') }}">Clear</a>
            @endif
        </form>

        <section class="card">
            <div class="card-header">
                <h2 class="section-title">Library books</h2>
                <p class="summary-line">
                    Showing {{ $books->firstItem() ?? 0 }}
                    to {{ $books->lastItem() ?? 0 }}
                    of {{ $books->total() }} books
                </p>
            </div>

            @if ($books->count() > 0)
                <div class="table-wrap">
                    <table class="data-table">
                        <caption class="sr-only">Library books</caption>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr>
                                    <td>
                                        <a class="table-link" href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a>
                                    </td>
                                    <td>{{ $book->author }}</td>
                                    <td>
                                        @if ($book->status === 'available')
                                            <span class="badge badge-success">Available</span>
                                        @elseif ($book->status === 'borrowed')
                                            <span class="badge badge-warning">Borrowed</span>
                                        @else
                                            <span class="badge badge-neutral">{{ ucfirst($book->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="row-actions">
                                            <a class="btn btn-secondary btn-sm" href="{{ route('books.show', $book->id) }}">View</a>

                                            @can('update', $book)
                                                <a class="btn btn-outline btn-sm" href="{{ route('books.edit', $book->id) }}">Edit</a>
                                            @endcan

                                            @can('delete', $book)
                                                <form class="inline-form" action="{{ route('books.destroy', $book->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Are you sure you want to delete this book?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $books->links('pagination.library') }}
            @else
                <div class="empty-state">
                    <strong>No books found</strong>
                    Try a different search, or clear the current filter.
                </div>
            @endif
        </section>
    </div>
@endsection

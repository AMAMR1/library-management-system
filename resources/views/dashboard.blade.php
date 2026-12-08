@extends('layouts.app')

@section('content')
    <div class="dashboard-header">
        <div>
            <h2 class="page-title">Welcome back, {{ Auth::user()->name }}</h2>
            <p class="page-description">A snapshot of the catalog, availability, and books that are out right now.</p>
        </div>
        <div class="shortcut-row">
            <a class="btn btn-secondary" href="{{ route('books.index') }}">Browse books</a>
            @can('create', App\Models\Book::class)
                <a class="btn btn-primary" href="{{ route('books.create') }}">Add book</a>
            @endcan
        </div>
    </div>

    <section class="stat-grid" aria-label="Library summary">
        <a class="stat-card" href="{{ route('books.index') }}">
            <span class="stat-card-top">
                <span class="stat-label">Total books</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>
                </span>
            </span>
            <span class="stat-value">{{ $totalBooks }}</span>
        </a>

        <a class="stat-card" href="{{ route('books.index', ['status' => 'available']) }}">
            <span class="stat-card-top">
                <span class="stat-label">Available books</span>
                <span class="stat-icon success" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
            </span>
            <span class="stat-value">{{ $availableBooks }}</span>
        </a>

        <a class="stat-card" href="{{ route('books.index', ['status' => 'borrowed']) }}">
            <span class="stat-card-top">
                <span class="stat-label">Borrowed books</span>
                <span class="stat-icon warning" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v6l4 2"/></svg>
                </span>
            </span>
            <span class="stat-value">{{ $borrowedBooksCount }}</span>
        </a>

        @can('viewAny', App\Models\Member::class)
        <a class="stat-card" href="{{ route('members.index') }}">
            <span class="stat-card-top">
                <span class="stat-label">Total members</span>
                <span class="stat-icon info" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3"/></svg>
                </span>
            </span>
            <span class="stat-value">{{ $totalMembers }}</span>
        </a>
        @endcan
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="section-title">Currently borrowed books</h2>
            <a class="btn btn-secondary btn-sm" href="{{ route('borrowings.history') }}">Full history</a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <caption class="sr-only">Books that are currently borrowed</caption>
                <thead>
                    <tr>
                        <th>Book title</th>
                        <th>Member</th>
                        <th>Author</th>
                        <th>Borrowed date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowedBooks as $book)
                        <tr>
                            <td>
                                <a class="table-link" href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a>
                            </td>
                            <td>
                                @if ($book->member)
                                    @can('view', $book->member)
                                        <a class="table-link" href="{{ route('members.show', $book->member->id) }}">{{ $book->member->name }}</a>
                                    @else
                                        {{ $book->member->name }}
                                    @endcan
                                @else
                                    Unknown member
                                @endif
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->borrowed_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <strong>Nothing is checked out</strong>
                                    Every book is currently on the shelf.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

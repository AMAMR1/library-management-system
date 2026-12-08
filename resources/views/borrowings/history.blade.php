@extends('layouts.app')

@section('content')
    <div class="page-toolbar">
        <div>
            <h2 class="page-title">Borrowing history</h2>
            <p class="page-description">Complete record of borrowed and returned books.</p>
        </div>
    </div>

    <section class="card">
        @if ($borrowings->isEmpty())
            <div class="empty-state">
                <strong>No borrowing records found</strong>
                Loans will appear here after a book is borrowed.
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <caption class="sr-only">Borrowing history</caption>
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Borrowed at</th>
                            <th>Returned at</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($borrowings as $borrowing)
                            <tr>
                                <td>
                                    @if ($borrowing->book)
                                        <a class="table-link" href="{{ route('books.show', $borrowing->book->id) }}">{{ $borrowing->book->title }}</a>
                                        <span class="cell-sub">{{ $borrowing->book->author }}</span>
                                    @else
                                        Book unavailable
                                    @endif
                                </td>
                                <td>
                                    @if ($borrowing->member)
                                        @can('view', $borrowing->member)
                                            <a class="table-link" href="{{ route('members.show', $borrowing->member->id) }}">{{ $borrowing->member->name }}</a>
                                        @else
                                            {{ $borrowing->member->name }}
                                        @endcan
                                    @else
                                        Member unavailable
                                    @endif
                                </td>
                                <td>{{ $borrowing->borrowed_at?->format('d M Y, h:i A') }}</td>
                                <td>{{ $borrowing->returned_at?->format('d M Y, h:i A') ?? 'Not returned' }}</td>
                                <td>
                                    @if ($borrowing->returned_at)
                                        <span class="badge badge-success">Returned</span>
                                    @else
                                        <span class="badge badge-warning">Borrowed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $borrowings->links('pagination.library') }}
        @endif
    </section>
@endsection


@extends('layouts.app')

@section('content')

    <h1>Borrowing History</h1>
    <p>Complete record of borrowed and returned books.</p>

    @if ($borrowings->isEmpty())
        <p>No borrowing records found.</p>
    @else

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr>
                    <th style="padding: 10px; border: 1px solid #ddd;">Book</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Member</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Borrowed At</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Returned At</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($borrowings as $borrowing)
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $borrowing->book->title ?? 'Book unavailable' }}
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $borrowing->member->name ?? 'Member unavailable' }}
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $borrowing->borrowed_at?->format('d M Y, h:i A') }}
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $borrowing->returned_at?->format('d M Y, h:i A') ?? 'Not returned' }}
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            @if ($borrowing->returned_at)
                                <span style="color: green;">Returned</span>
                            @else
                                <span style="color: #b45309;">Borrowed</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $borrowings->links() }}
        </div>

    @endif

@endsection

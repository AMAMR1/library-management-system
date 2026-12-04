@extends('layouts.app')

@section('content')
    <h1>Book Details</h1>
    <p><strong>Book ID:</strong> {{ $book->id }}</p>
    <p><strong>Title:</strong> {{ $book->title }}</p>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Status:</strong> {{ $book->status }}</p>
    <p><strong>Member ID:</strong> {{ $book->member_id ?? 'None' }}</p>

    <hr>

    {{-- Session Flash Messages --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    {{-- Action Forms Based on Book Status --}}
    @if($book->status === 'available')
        <h3>Borrow This Book</h3>

        <form action="{{ route('books.borrow', $book->id) }}" method="POST">
            @csrf

            <label for="member_id">Member:</label>
            <select name="member_id" id="member_id" required>
                <option value="">-- Select Member --</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>

            @error('member_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror

            <button type="submit">Borrow Book</button>
        </form>

    @elseif($book->status === 'borrowed')
        <h3>Return This Book</h3>

        <form action="{{ route('books.return', $book->id) }}" method="POST">
            @csrf
            <button type="submit">Return Book</button>
        </form>
    @endif

@endsection
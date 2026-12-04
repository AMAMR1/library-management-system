@extends('layouts.app')

@section('content')
    <h1>Edit Book</h1>

    @if ($errors->any())
        <div style="padding: 10px; background-color: #fee2e2; color: #7f1d1d; border-radius: 6px; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @can('update', $book)
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Title:</label>
            <input
                type="text"
                name="title"
                id="title"
                placeholder="Enter a book title"
                value="{{ old('title', $book->title) }}"
            >
            <br>

            <label for="author">Author:</label>
            <input
                type="text"
                name="author"
                id="author"
                placeholder="Enter the author's name"
                value="{{ old('author', $book->author) }}"
            >
            <br><br>

            <button type="submit">Update Book</button>
        </form>
    @endcan
@endsection
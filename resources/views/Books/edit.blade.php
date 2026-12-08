@extends('layouts.app')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <div>
                <h2 class="section-title">Edit book</h2>
                <p class="page-description">Update the title or author. Status changes happen when a book is borrowed or returned.</p>
            </div>
        </div>

        @can('update', $book)
            <form class="card-body form-stack" action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>The book could not be updated.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label" for="title">Title</label>
                    <input
                        class="form-control"
                        type="text"
                        name="title"
                        id="title"
                        placeholder="Enter a book title"
                        value="{{ old('title', $book->title) }}"
                        required
                    >
                    @error('title')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="author">Author</label>
                    <input
                        class="form-control"
                        type="text"
                        name="author"
                        id="author"
                        placeholder="Enter the author's name"
                        value="{{ old('author', $book->author) }}"
                        required
                    >
                    @error('author')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Update book</button>
                    <a class="btn btn-secondary" href="{{ route('books.show', $book->id) }}">Cancel</a>
                </div>
            </form>
        @endcan
    </div>
@endsection

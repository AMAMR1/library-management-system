@extends('layouts.app')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <div>
                <h2 class="section-title">New book</h2>
                <p class="page-description">Title and author are required. New books are added as available.</p>
            </div>
        </div>

        <form class="card-body form-stack" action="{{ route('books.store') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Please correct the highlighted fields.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="title">Title</label>
                <input class="form-control" type="text" name="title" id="title" value="{{ old('title') }}" placeholder="Enter a book title" required>
                @error('title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="author">Author</label>
                <input class="form-control" type="text" name="author" id="author" value="{{ old('author') }}" placeholder="Enter the author's name" required>
                @error('author')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Create book</button>
                <a class="btn btn-secondary" href="{{ route('books.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection

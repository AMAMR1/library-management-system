@extends('layouts.app')

@section('content')

<h1>Create a New Book</h1>

<form action="{{ route('books.store') }}" method="POST">

    @csrf

    <label for="title">Title:</label>
    <input
        type="text"
        name="title"
        id="title"
        value="{{ old('title') }}"
    >

    @error('title')
        <p>{{ $message }}</p>
    @enderror

    <br>

    <label for="author">Author:</label>
    <input
        type="text"
        name="author"
        id="author"
        value="{{ old('author') }}"
    >

    @error('author')
        <p>{{ $message }}</p>
    @enderror

    <br>

   
   

    <button type="submit">Create Book</button>

</form>

@endsection
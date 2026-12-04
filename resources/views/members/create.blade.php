@extends('layouts.app')
@section('content')
<form action="{{ route('members.store') }}" method="POST">
    @csrf

    <label for="name">Name</label>
    <input type="text" name="name" id="name"><br>

    <label for="email">Email</label>
    <input type="email" name="email" id="email"><br>

    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone"><br>

    <button type="submit">Submit</button>
</form>
@endsection
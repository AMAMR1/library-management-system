<h1>Member Details</h1>
<p>Name: {{ $member->name }}</p>
<p>Email: {{ $member->email }}</p>
<p>Phone: {{ $member->phone }}</p>

<h3>Member's Borrowed Books</h3>

{{-- Fix #3 & #4: Use @forelse to loop through books and display empty state --}}
@forelse ($member->books as $book)
    <div>
        <p>Title: {{ $book->title }}</p>
        <p>Author: {{ $book->author }}</p>
        <p>Status: {{ $book->status }}</p>
    </div>
    <hr>
@empty
    <p>No books currently assigned.</p>
@endforelse
<nav style="background-color: #f8f9fa; padding: 15px; margin-bottom: 20px; border-bottom: 1px solid #e7e7e7;">
    <ul style="list-style-type: none; margin: 0; padding: 0; display: flex; gap: 20px;">
        <li>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </li>
        <li>
            <a href="{{ route('books.index') }}">Books</a>
        </li>
        <li>
            <a href="{{ route('books.create') }}">Create Book</a>
        </li>
        @can('viewAny', App\Models\Member::class)
        <li>
            <a href="{{ route('members.index') }}">Members</a>
        </li>
        <li>
            <a href="{{ route('members.create') }}">Create Member</a>
        </li>
        @endcan
        <li>
            <a href="{{ route('borrowings.history') }}">
    Borrowing History</a>
        </li>
    </ul>
</nav>

@extends('layouts.app')

@section('content')
    <div class="detail-grid">
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="section-title">{{ $member->name }}</h2>
                    <p class="page-description">Member profile</p>
                </div>
            </div>
            <div class="card-body">
                <dl class="meta-list">
                    <div>
                        <dt>Name</dt>
                        <dd>{{ $member->name }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></dd>
                    </div>
                    <div>
                        <dt>Phone</dt>
                        <dd>{{ $member->phone }}</dd>
                    </div>
                </dl>

                <div class="form-actions" style="margin-top: 18px;">
                    <a class="btn btn-secondary" href="{{ route('members.index') }}">Back to members</a>
                    @can('update', $member)
                        <a class="btn btn-outline" href="{{ route('members.edit', $member->id) }}">Edit member</a>
                    @endcan
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="section-title">Current books</h2>
            </div>
            <div class="card-body">
                @forelse ($member->books as $book)
                    <article class="record">
                        <div>
                            <a class="table-link" href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a>
                            <span class="cell-sub">{{ $book->author }}</span>
                        </div>
                        @if ($book->status === 'available')
                            <span class="badge badge-success">Available</span>
                        @elseif ($book->status === 'borrowed')
                            <span class="badge badge-warning">Borrowed</span>
                        @else
                            <span class="badge badge-neutral">{{ ucfirst($book->status) }}</span>
                        @endif
                    </article>
                @empty
                    <div class="empty-state">
                        <strong>No books currently assigned</strong>
                        This member does not have a book checked out.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection

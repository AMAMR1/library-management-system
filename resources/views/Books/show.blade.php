@extends('layouts.app')

@section('content')
    <div class="stack">
        @include('partials.alerts')

        <div class="detail-grid">
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="section-title">{{ $book->title }}</h2>
                        <p class="page-description">Catalog record</p>
                    </div>
                    @if ($book->status === 'available')
                        <span class="badge badge-success">Available</span>
                    @elseif ($book->status === 'borrowed')
                        <span class="badge badge-warning">Borrowed</span>
                    @else
                        <span class="badge badge-neutral">{{ ucfirst($book->status) }}</span>
                    @endif
                </div>

                <div class="card-body">
                    <dl class="meta-list">
                        <div>
                            <dt>Book ID</dt>
                            <dd>{{ $book->id }}</dd>
                        </div>
                        <div>
                            <dt>Title</dt>
                            <dd>{{ $book->title }}</dd>
                        </div>
                        <div>
                            <dt>Author</dt>
                            <dd>{{ $book->author }}</dd>
                        </div>
                        <div>
                            <dt>Status</dt>
                            <dd>{{ ucfirst($book->status) }}</dd>
                        </div>
                        <div>
                            <dt>Member</dt>
                            <dd>
                                @if ($book->member)
                                    @can('view', $book->member)
                                        <a href="{{ route('members.show', $book->member->id) }}">{{ $book->member->name }}</a>
                                    @else
                                        {{ $book->member->name }}
                                    @endcan
                                @else
                                    {{ $book->member_id ?? 'None' }}
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt>Borrowed at</dt>
                            <dd>{{ $book->borrowed_at?->format('d M Y, h:i A') ?? 'Not currently borrowed' }}</dd>
                        </div>
                    </dl>

                    <div class="form-actions" style="margin-top: 18px;">
                        <a class="btn btn-secondary" href="{{ route('books.index') }}">Back to books</a>
                        @can('update', $book)
                            <a class="btn btn-outline" href="{{ route('books.edit', $book->id) }}">Edit details</a>
                        @endcan
                    </div>
                </div>
            </section>

            <aside class="card">
                <div class="card-header">
                    <h2 class="section-title">
                        @if ($book->status === 'available')
                            Borrow this book
                        @elseif ($book->status === 'borrowed')
                            Return this book
                        @else
                            Circulation
                        @endif
                    </h2>
                </div>

                <div class="card-body">
                    @if ($book->status === 'available')
                        @if ($members->isEmpty())
                            <p class="form-hint">Add a member before this book can be borrowed.</p>
                            @can('create', App\Models\Member::class)
                                <div class="form-actions" style="margin-top: 14px;">
                                    <a class="btn btn-primary" href="{{ route('members.create') }}">Add member</a>
                                </div>
                            @endcan
                        @else
                            <form class="form-stack" action="{{ route('books.borrow', $book->id) }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label class="form-label" for="member_id">Member</label>
                                    <select class="form-control" name="member_id" id="member_id" required>
                                        <option value="">Select a member</option>
                                        @foreach ($members as $member)
                                            <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                                                {{ $member->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('member_id')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button class="btn btn-primary" type="submit">Borrow book</button>
                            </form>
                        @endif
                    @elseif ($book->status === 'borrowed')
                        <p class="page-description">Mark this copy as returned. The borrowing history keeps the original loan.</p>
                        <form action="{{ route('books.return', $book->id) }}" method="POST" style="margin-top: 16px;">
                            @csrf
                            <button class="btn btn-success" type="submit">Return book</button>
                        </form>
                    @else
                        <p class="form-hint">This title is not available to borrow or return.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection

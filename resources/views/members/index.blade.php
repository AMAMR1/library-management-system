@extends('layouts.app')

@section('content')
    <div class="page-toolbar">
        <div>
            <h2 class="page-title">{{ $listName }}</h2>
            <p class="page-description">{{ $totalMembers }} {{ \Illuminate\Support\Str::plural('member', $totalMembers) }} registered.</p>
        </div>

        @can('create', App\Models\Member::class)
            <a class="btn btn-primary" href="{{ route('members.create') }}">Add member</a>
        @endcan
    </div>

    <div class="stack">
        @include('partials.alerts')

        <section class="card" x-data="{ q: '' }">
            <div class="card-header">
                <h2 class="section-title">Directory</h2>
                @if ($member->isNotEmpty())
                    <div class="toolbar-search">
                        <label class="sr-only" for="member-search">Search members</label>
                        <input
                            id="member-search"
                            class="form-control"
                            type="search"
                            placeholder="Search by name, email, or phone"
                            x-model="q"
                        >
                    </div>
                @endif
            </div>

            @if ($member->isEmpty())
                <div class="empty-state">
                    <strong>No members yet</strong>
                    Registered members will appear in this directory.
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <caption class="sr-only">{{ $listName }}</caption>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($member as $libraryMember)
                                <tr
                                    data-search="{{ \Illuminate\Support\Str::lower($libraryMember->name.' '.$libraryMember->email.' '.$libraryMember->phone) }}"
                                    x-show="!q || ($el.dataset.search || '').includes(q.toLowerCase())"
                                >
                                    <td>
                                        <a class="table-link" href="{{ route('members.show', $libraryMember->id) }}">{{ $libraryMember->name }}</a>
                                    </td>
                                    <td>{{ $libraryMember->email }}</td>
                                    <td>{{ $libraryMember->phone }}</td>
                                    <td>
                                        <div class="row-actions">
                                            <a class="btn btn-secondary btn-sm" href="{{ route('members.show', $libraryMember->id) }}">View</a>

                                            @can('update', $libraryMember)
                                                <a class="btn btn-outline btn-sm" href="{{ route('members.edit', $libraryMember->id) }}">Edit</a>
                                            @endcan

                                            @can('delete', $libraryMember)
                                                <form class="inline-form" action="{{ route('members.destroy', $libraryMember->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Are you sure you want to delete this member?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection

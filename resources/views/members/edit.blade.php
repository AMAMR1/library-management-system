@extends('layouts.app')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <div>
                <h2 class="section-title">Edit member</h2>
                <p class="page-description">Update this member's contact details.</p>
            </div>
        </div>

        <form class="card-body form-stack" action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>The member could not be updated.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" placeholder="Enter a member name" value="{{ old('name', $member->name) }}" required>
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" name="email" id="email" placeholder="Enter the member's email" value="{{ old('email', $member->email) }}" required>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone</label>
                <input class="form-control" type="tel" name="phone" id="phone" placeholder="Enter the member's phone" value="{{ old('phone', $member->phone) }}" required>
                @error('phone')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Update member</button>
                <a class="btn btn-secondary" href="{{ route('members.show', $member->id) }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection

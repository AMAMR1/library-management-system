@extends('layouts.app')

@section('content')
    <div class="card form-card">
        <div class="card-header">
            <div>
                <h2 class="section-title">New member</h2>
                <p class="page-description">Name, email, and phone are required. Email and phone must be unique.</p>
            </div>
        </div>

        <form class="card-body form-stack" action="{{ route('members.store') }}" method="POST">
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
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Enter a member name" required>
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone</label>
                <input class="form-control" type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Enter a phone number" required>
                @error('phone')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Create member</button>
                <a class="btn btn-secondary" href="{{ route('members.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection

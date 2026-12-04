@props(['title', 'author', 'status'])

@php
    $statusClass = strtolower($status) === 'available' ? 'badge-available' : 'badge-borrowed';
@endphp

<div class="book-card">
    <div class="card-header">
        <h3 class="card-title">{{ $title }}</h3>
        <span class="badge {{ $statusClass }}">{{ ucfirst($status) }}</span>
    </div>
    <div class="card-body">
        <p class="card-author"><span>Author:</span> {{ $author }}</p>

    </div>
    
    

</div>

<style>
    .book-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 1.25rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .book-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .card-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        line-height: 1.375;
    }
    .card-author {
        margin: 0;
        font-size: 0.875rem;
        color: #4b5563;
    }
    .card-author span {
        font-weight: 500;
        color: #9ca3af;
    }
    .badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        text-transform: capitalize;
        white-space: nowrap;
    }
    .badge-available {
        background-color: #d1fae5;
        color: #065f46;
    }
    .badge-borrowed {
        background-color: #fee2e2;
        color: #991b1b;
    }
</style>
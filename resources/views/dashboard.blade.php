
<style>
    .dashboard-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--text-primary);
        box-sizing: border-box;
    }

    .dashboard-page * {
        box-sizing: border-box;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 28px;
    }

    .dashboard-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .dashboard-header p {
        color: var(--text-secondary);
        font-size: 14px;
        margin: 6px 0 0;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: var(--surface);
        padding: 22px;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
    }

    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stat-card h3 {
        color: var(--text-secondary);
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 12px;
    }

    .stat-card p {
        color: var(--text-primary);
        font-size: 30px;
        font-weight: 700;
        margin: 0;
    }

    .dashboard-section {
        background: var(--surface);
        color: var(--text-primary);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 22px;
        box-shadow: var(--shadow-sm);
    }

    .dashboard-section h2 {
        color: var(--text-primary);
        font-size: 19px;
        font-weight: 700;
        margin: 0 0 20px;
    }

    .dashboard-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
        text-align: left;
    }

    .dashboard-table th {
        background: var(--surface-secondary);
        color: var(--text-secondary);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 14px;
    }

    .dashboard-table td {
        padding: 16px 14px;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        font-size: 14px;
    }

    .dashboard-table tbody tr {
        transition: background-color var(--transition);
    }

    .dashboard-table tbody tr:hover {
        background: var(--surface-secondary);
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-empty {
        text-align: center;
        color: var(--text-secondary) !important;
        padding: 28px !important;
    }

    @media (max-width: 900px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 500px) {
        .dashboard-header {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .dashboard-header h1 {
            font-size: 22px;
        }

        .dashboard-stats {
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-card p {
            font-size: 25px;
        }

        .dashboard-section {
            padding: 15px;
        }
    }
</style>

<div class="dashboard-page">

    <div class="dashboard-header">
        <div>
            <h1>Library Dashboard</h1>
            <p>Overview of your library activities</p>
        </div>
    </div>

    <div class="dashboard-stats">

        <div class="stat-card">
            <h3>Total Books</h3>
            <p>{{ $totalBooks }}</p>
        </div>

        <div class="stat-card">
            <h3>Available Books</h3>
            <p>{{ $availableBooks }}</p>
        </div>

        <div class="stat-card">
            <h3>Borrowed Books</h3>
            <p>{{ $borrowedBooksCount }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Members</h3>
            <p>{{ $totalMembers }}</p>
        </div>

    </div>

    <section class="dashboard-section">

        <h2>Currently Borrowed Books</h2>

        <div class="dashboard-table-wrapper">
            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Member Name</th>
                        <th>Author Name</th>
                        <th>Borrowed Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($borrowedBooks as $book)
                        <tr>
                            <td>{{ $book->title }}</td>

                            <td>
                                {{ $book->member?->name ?? 'Unknown Member' }}
                            </td>

                            <td>{{ $book->author }}</td>

                            <td>
                                {{ $book->borrowed_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="dashboard-empty">
                                No books are currently borrowed.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

</div>

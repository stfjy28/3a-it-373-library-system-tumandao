@extends('layouts.app')
@section('title', 'Borrow History')
@section('content')
    <h1>Borrow History</h1>

    <form method="GET" action="{{ route('borrowings.index') }}" class="search-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search borrower or book title">
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Book</th>
                <th>Borrower</th>
                <th>Processed by</th>
                <th>Borrowed on</th>
                <th>Due date</th>
                <th>Returned on</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->book->title ?? 'Deleted book' }}</td>
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->user->name ?? '—' }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y g:i A') }}</td>
                    <td>{{ $borrowing->due_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('M d, Y g:i A') : '—' }}</td>
                    <td>
                        @if($borrowing->returned_at)
                            <span class="badge">Returned</span>
                        @elseif($borrowing->due_at->lt(today()))
                            <span class="badge badge-overdue">⚠ Overdue</span>
                        @else
                            <span class="badge">Borrowed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No borrow history yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $borrowings->links('pagination::bootstrap-4') }}
@endsection
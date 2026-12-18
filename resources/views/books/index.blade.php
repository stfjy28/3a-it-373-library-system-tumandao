@extends('layouts.app')
@section('title', 'Books')
@section('content')

<style>
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 16px;
        margin: 10px 0 26px;
    }
    .stat {
        background: #fff;
        border: 1px solid #f4b6c7;
        border-radius: 24px;
        padding: 18px 20px;
        text-align: center;
        color: #6b4a55;
        font-size: .85rem;
        box-shadow: 0 8px 22px rgba(217, 139, 163, .18);
    }
    .stat span {
        display: block;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 2.2rem;
        line-height: 1.2;
        color: #d98ba3;
    }
    .stat-overdue { background: #fff6f6; border-color: #f2b5b5; }
    .stat-overdue span { color: #d9534f; }

    form.search-form { display: flex; gap: 10px; align-items: center; margin: 16px 0 24px; }
    form.search-form input[type="text"] { flex: 1 1 auto; margin: 0; }
    form.search-form select { flex: 0 0 170px; width: 170px; margin: 0; }
    form.search-form button { width: auto; margin: 0; }
</style>

    <h1>Books</h1>
    <div class="stats">
    <div class="stat"><span>{{ $stats['total'] }}</span> Total books</div>
    <div class="stat"><span>{{ $stats['available'] }}</span> Available</div>
    <div class="stat"><span>{{ $stats['borrowed'] }}</span> Borrowed</div>
    <div class="stat stat-overdue"><span>{{ $stats['overdue'] }}</span> Overdue</div>
</div>
    <a href="{{ route('books.create') }}" role="button">Add Book</a>
    <form method="GET" action="{{ route('books.index') }}" class="search-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author">
        <select name="status" onchange="this.form.submit()">
    <option value="">All books</option>
    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
</select>
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Status</th>
                <th>Due date</th>
                <th>Borrow / Return</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="60">
                        @endif
                    </td>

                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->year }}</td>
                    <td>
    @if($book->status === 'borrowed')
        <span class="badge">Borrowed by {{ $book->borrower_name }}</span>
        @if($book->is_overdue)
            <span class="badge badge-overdue">⚠ Overdue</span>
        @endif
    @else
        <span class="badge">Available</span>
    @endif
</td>
<td>
    {{ $book->due_date ? $book->due_date->format('M d, Y') : '—' }}
</td>
<td>
    @if($book->status === 'borrowed')
        <form method="POST" action="{{ route('books.return', $book) }}">
            @csrf
            <button type="submit" class="btn-soft">Return</button>
        </form>
    @else
        <form method="POST" action="{{ route('books.borrow', $book) }}" class="inline-form">
            @csrf
            <input type="text" name="borrower_name" placeholder="Borrower name" required>
            <button type="submit">Borrow</button>
        </form>
    @endif
</td>
                    <td>
                        <a href="{{ route('books.edit', $book) }}">Edit</a>
                        @if (auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        @endif

                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
    {{ $books->links('pagination::bootstrap-4') }}
@endsection

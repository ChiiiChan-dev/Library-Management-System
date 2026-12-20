@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <div class="page-head">
        <h1>Books</h1>
        <a href="{{ route('books.create') }}" role="button">Add book</a>
    </div>

    <form class="filters" method="GET" action="{{ route('books.index') }}" role="search">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by title or author" aria-label="Search by title or author">

        <div class="grid">
            <select name="category" aria-label="Category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="status" aria-label="Availability">
                <option value="">Any availability</option>
                <option value="available" @selected(request('status') === 'available')>Available</option>
                <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
            </select>

            <select name="sort" aria-label="Sort by">
                <option value="title" @selected($sort === 'title')>Sort by title</option>
                <option value="author" @selected($sort === 'author')>Sort by author</option>
                <option value="year" @selected($sort === 'year')>Sort by year</option>
            </select>

            <select name="direction" aria-label="Sort direction">
                <option value="asc" @selected($direction === 'asc')>Ascending</option>
                <option value="desc" @selected($direction === 'desc')>Descending</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Apply</button>
            @if (request()->hasAny(['search', 'category', 'status', 'sort', 'direction']))
                <a href="{{ route('books.index') }}">Clear filters</a>
            @endif
        </div>
    </form>

    <p class="result-count">
        @if ($books->total() > 0)
            Showing {{ $books->firstItem() }} to {{ $books->lastItem() }} of {{ $books->total() }} {{ \Illuminate\Support\Str::plural('book', $books->total()) }}
        @endif
    </p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Book</th>
                    <th scope="col">Category</th>
                    <th scope="col">Year</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            <div class="book-cell">
                                @include('partials.cover', ['book' => $book, 'size' => 40])
                                <div>
                                    <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a><br>
                                    <small>{{ $book->author }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $book->category?->name ?? '—' }}</td>
                        <td>{{ $book->year ?? '—' }}</td>
                        <td>@include('partials.status', ['book' => $book])</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('books.edit', $book) }}">Edit</a>
                                @if (auth()->user()->isAdmin())
                                    <form class="inline" method="POST" action="{{ route('books.destroy', $book) }}"
                                        onsubmit="return confirm(@js('Delete "' . $book->title . '"? This cannot be undone.'))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-small outline secondary">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            No books match your filters.
                            <a href="{{ route('books.index') }}">Clear filters</a> or
                            <a href="{{ route('books.create') }}">add a book</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">{{ $books->links('pagination::bootstrap-4') }}</div>
@endsection

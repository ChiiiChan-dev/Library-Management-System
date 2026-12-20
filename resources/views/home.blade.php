@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <section class="hero">
        <h1>Library System</h1>
        <p>Find a book, borrow it for {{ \App\Models\Loan::LOAN_DAYS }} days and return it when you are done.</p>
        <form class="search-row" method="GET" action="{{ route('books.index') }}" role="search">
            <input type="search" name="search" placeholder="Search by title or author" aria-label="Search by title or author">
            <button type="submit">Search</button>
        </form>
    </section>

    @if ($overdueCount > 0)
        <div class="notice" role="status">
            {{ $overdueCount }} {{ \Illuminate\Support\Str::plural('loan', $overdueCount) }} overdue.
            <a href="{{ route('dashboard') }}">See who has them</a>
        </div>
    @endif

    <div class="stats">
        <a class="stat" href="{{ route('books.index') }}">
            <span class="value">{{ $stats['books'] }}</span>
            <span class="label">Books in the catalogue</span>
        </a>
        <a class="stat" href="{{ route('books.index', ['status' => 'available']) }}">
            <span class="value">{{ $stats['available'] }}</span>
            <span class="label">Available now</span>
        </a>
        <a class="stat" href="{{ route('books.index', ['status' => 'borrowed']) }}">
            <span class="value">{{ $stats['borrowed'] }}</span>
            <span class="label">Currently borrowed</span>
        </a>
        @if ($overdueCount > 0)
            <a class="stat warn" href="{{ route('dashboard') }}">
                <span class="value">{{ $overdueCount }}</span>
                <span class="label">Overdue</span>
            </a>
        @endif
    </div>

    <div class="home-cols">
        <section>
            <h2>Recently added</h2>
            @if ($recentBooks->isEmpty())
                <p class="empty">No books yet.
                    @auth <a href="{{ route('books.create') }}">Add the first one</a>. @endauth
                </p>
            @else
                <ul class="plain-list">
                    @foreach ($recentBooks as $book)
                        <li>
                            @include('partials.cover', ['book' => $book, 'size' => 44])
                            <span class="grow">
                                <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                                <span class="sub">{{ $book->author }}@if ($book->year), {{ $book->year }}@endif</span>
                            </span>
                            @include('partials.status', ['book' => $book])
                        </li>
                    @endforeach
                </ul>
                <p><a href="{{ route('books.index') }}">Browse all books</a></p>
            @endif
        </section>

        <aside>
            @auth
                <h2>Your loans</h2>
                @if ($myLoans->isEmpty())
                    <p class="meta">You have nothing borrowed right now.</p>
                @else
                    <ul class="plain-list">
                        @foreach ($myLoans as $loan)
                            <li>
                                <span class="grow">
                                    <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a>
                                    <span class="sub">Due {{ $loan->due_at->format('M j, Y') }}</span>
                                </span>
                                @if ($loan->isOverdue())
                                    <span class="badge badge-late">Overdue</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <p><a href="{{ route('loans.index') }}">Manage my loans</a></p>
                @endif
            @else
                <h2>Borrow a book</h2>
                <p class="meta">Sign in to see the full catalogue and borrow books.</p>
                <div class="button-row">
                    <a href="{{ route('login') }}" role="button">Sign in</a>
                    <a href="{{ route('register') }}" role="button" class="outline secondary">Create account</a>
                </div>
            @endauth

            @if ($categories->isNotEmpty())
                <h2>Browse by category</h2>
                <ul class="plain-list cat-list">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('books.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
                            <span class="count">{{ $category->books_count }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </aside>
    </div>
@endsection

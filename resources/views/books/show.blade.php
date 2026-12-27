@extends('layouts.app')
@section('title', $book->title)
@section('content')
    @php $loan = $book->activeLoan; @endphp

    <div class="book-detail">
        @include('partials.cover', ['book' => $book, 'size' => 180, 'alt' => 'Cover of ' . $book->title])

        <div>
            <h1>{{ $book->title }}</h1>
            <p class="meta">
                By {{ $book->author }}@if ($book->year), {{ $book->year }}@endif
                @if ($book->category) <br>Category: {{ $book->category->name }} @endif
            </p>

            <p>
                @include('partials.status', ['book' => $book])
                @if ($loan)
                    Due {{ $loan->due_at->format('M j, Y') }}.
                    @if ($loan->user_id === auth()->id())
                        You have this book.
                    @elseif (auth()->user()->isAdmin())
                        Borrowed by {{ $loan->user->name }}.
                    @endif
                @endif
            </p>

            <div class="button-row">
                @if (! $loan)
                    <form method="POST" action="{{ route('loans.store', $book) }}">
                        @csrf
                        <button type="submit">Borrow for {{ \App\Models\Loan::LOAN_DAYS }} days</button>
                    </form>
                @elseif ($loan->user_id === auth()->id() || auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('loans.return', $loan) }}">
                        @csrf
                        <button type="submit">Return this book</button>
                    </form>
                @endif
                <a href="{{ route('books.edit', $book) }}" role="button" class="outline secondary">Edit</a>
                <a href="{{ route('books.index') }}">Back to books</a>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <h1>Dashboard</h1>
    </div>

    <div class="stats">
        <div class="stat">
            <span class="value">{{ $stats['books'] }}</span>
            <span class="label">Total books</span>
        </div>
        <div class="stat">
            <span class="value">{{ $stats['available'] }}</span>
            <span class="label">Available</span>
        </div>
        <div class="stat">
            <span class="value">{{ $stats['borrowed'] }}</span>
            <span class="label">Borrowed</span>
        </div>
        <div class="stat {{ $stats['overdue'] > 0 ? 'warn' : '' }}">
            <span class="value">{{ $stats['overdue'] }}</span>
            <span class="label">Overdue</span>
        </div>
        <div class="stat">
            <span class="value">{{ $stats['members'] }}</span>
            <span class="label">Members</span>
        </div>
    </div>

    <h2>Overdue loans</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Book</th>
                    <th scope="col">Borrower</th>
                    <th scope="col">Due</th>
                    <th scope="col">Days overdue</th>
                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($overdueLoans as $loan)
                    <tr>
                        <td><a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->due_at->format('M j, Y') }}</td>
                        <td><span class="badge badge-late">{{ $loan->daysOverdue() }}</span></td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('loans.return', $loan) }}">
                                @csrf
                                <button type="submit" class="btn-small">Mark returned</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">Nothing is overdue.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2>Books per category</h2>
    <div class="table-wrap">
        <table>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <th scope="row">{{ $category->name }}</th>
                        <td style="width: 60%"><progress value="{{ $category->books_count }}" max="{{ $maxCount }}" aria-label="{{ $category->name }}"></progress></td>
                        <td>{{ $category->books_count }}</td>
                    </tr>
                @endforeach
                @if ($uncategorized > 0)
                    <tr>
                        <th scope="row">No category</th>
                        <td style="width: 60%"><progress value="{{ $uncategorized }}" max="{{ $maxCount }}" aria-label="No category"></progress></td>
                        <td>{{ $uncategorized }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <h2>Recent activity</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Book</th>
                    <th scope="col">Borrower</th>
                    <th scope="col">Borrowed</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentLoans as $loan)
                    <tr>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->borrowed_at->format('M j, Y') }}</td>
                        <td>
                            @if (! $loan->isActive())
                                <span class="badge badge-done">Returned</span>
                            @elseif ($loan->isOverdue())
                                <span class="badge badge-late">Overdue</span>
                            @else
                                <span class="badge badge-out">Out</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No loans yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'My loans')
@section('content')
    <div class="page-head">
        <h1>My loans</h1>
    </div>
    <p class="meta">You can borrow up to {{ \App\Models\Loan::MAX_ACTIVE_PER_USER }} books at a time.</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Book</th>
                    <th scope="col">Borrowed</th>
                    <th scope="col">Due</th>
                    <th scope="col">Status</th>
                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>
                            <div class="book-cell">
                                @include('partials.cover', ['book' => $loan->book, 'size' => 40])
                                <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a>
                            </div>
                        </td>
                        <td>{{ $loan->borrowed_at->format('M j, Y') }}</td>
                        <td>{{ $loan->due_at->format('M j, Y') }}</td>
                        <td>
                            @if (! $loan->isActive())
                                <span class="badge badge-done">Returned {{ $loan->returned_at->format('M j, Y') }}</span>
                            @elseif ($loan->isOverdue())
                                <span class="badge badge-late">Overdue by {{ $loan->daysOverdue() }} day(s)</span>
                            @else
                                <span class="badge badge-out">Due in {{ $loan->daysLeft() }} day(s)</span>
                            @endif
                        </td>
                        <td>
                            @if ($loan->isActive())
                                <form class="inline" method="POST" action="{{ route('loans.return', $loan) }}">
                                    @csrf
                                    <button type="submit" class="btn-small">Return</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">You have not borrowed anything yet. <a href="{{ route('books.index', ['status' => 'available']) }}">Find an available book</a>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /** "My loans": the signed-in user's current and past loans. */
    public function index(Request $request)
    {
        $loans = $request->user()
            ->loans()
            ->with('book')
            ->orderByRaw('returned_at IS NOT NULL') // active loans first
            ->orderBy('due_at')
            ->get();

        return view('loans.index', compact('loans'));
    }

    public function store(Request $request, Book $book)
    {
        $user = $request->user();

        if ($user->loans()->active()->count() >= Loan::MAX_ACTIVE_PER_USER) {
            return back()->with('error', 'You can borrow at most ' . Loan::MAX_ACTIVE_PER_USER . ' books at a time. Return one first.');
        }

        // Check + insert together so two people cannot grab the same book.
        $loan = DB::transaction(function () use ($book, $user) {
            if ($book->loans()->active()->exists()) {
                return null;
            }

            return Loan::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrowed_at' => now(),
                'due_at' => now()->addDays(Loan::LOAN_DAYS),
            ]);
        });

        if (! $loan) {
            return back()->with('error', 'Sorry, this book is already borrowed.');
        }

        return redirect()->route('books.show', $book)
            ->with('success', 'You borrowed "' . $book->title . '". Due ' . $loan->due_at->format('M j, Y') . '.');
    }

    public function return(Request $request, Loan $loan)
    {
        // Borrowers return their own books; admins can return anyone's.
        abort_unless(
            $loan->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );

        if (! $loan->isActive()) {
            return back()->with('error', 'This book was already returned.');
        }

        $loan->update(['returned_at' => now()]);

        return back()->with('success', '"' . $loan->book->title . '" returned. Thank you!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $stats = [
            'books' => Book::count(),
            'borrowed' => Loan::active()->count(),
        ];
        $stats['available'] = $stats['books'] - $stats['borrowed'];

        $categories = Category::withCount('books')->orderBy('name')->get();
        $recentBooks = Book::with(['category', 'activeLoan'])->latest('id')->limit(6)->get();

        // Personal / admin extras (empty for guests).
        $myLoans = $user ? $user->loans()->active()->with('book')->orderBy('due_at')->get() : collect();
        $overdueCount = $user?->isAdmin() ? Loan::overdue()->count() : 0;

        return view('home', compact('stats', 'categories', 'recentBooks', 'myLoans', 'overdueCount'));
    }
}

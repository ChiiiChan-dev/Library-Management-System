<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'books' => Book::count(),
            'borrowed' => Loan::active()->count(),
            'overdue' => Loan::overdue()->count(),
            'members' => User::count(),
        ];
        $stats['available'] = $stats['books'] - $stats['borrowed'];

        $categories = Category::withCount('books')->orderByDesc('books_count')->get();
        $uncategorized = Book::whereNull('category_id')->count();
        $maxCount = max(1, $categories->max('books_count'), $uncategorized);

        $overdueLoans = Loan::overdue()->with(['book', 'user'])->orderBy('due_at')->get();
        $recentLoans = Loan::with(['book', 'user'])->latest('borrowed_at')->limit(8)->get();

        return view('dashboard', compact('stats', 'categories', 'uncategorized', 'maxCount', 'overdueLoans', 'recentLoans'));
    }
}

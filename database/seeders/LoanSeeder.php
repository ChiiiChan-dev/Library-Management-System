<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /** Sample loans so the dashboard has something to show. Safe to skip. */
    public function run(): void
    {
        $users = User::whereIn('email', ['admin@example.com', 'staff@example.com'])->get();
        $books = Book::inRandomOrder()->limit(8)->get();

        if ($users->isEmpty() || $books->count() < 8) {
            return;
        }

        // [days ago borrowed, returned?]  14-day loans: 20 days ago => overdue
        $plan = [
            [2, false], [5, false], [20, false], [30, false], // active (last two overdue)
            [40, true], [25, true], [18, true], [9, true],    // returned
        ];

        foreach ($plan as $i => [$daysAgo, $returned]) {
            $borrowed = now()->subDays($daysAgo);
            Loan::create([
                'user_id' => $users[$i % $users->count()]->id,
                'book_id' => $books[$i]->id,
                'borrowed_at' => $borrowed,
                'due_at' => $borrowed->copy()->addDays(Loan::LOAN_DAYS),
                'returned_at' => $returned ? $borrowed->copy()->addDays(rand(3, 12)) : null,
            ]);
        }
    }
}

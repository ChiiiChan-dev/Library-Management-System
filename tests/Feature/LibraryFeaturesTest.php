<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'staff'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function book(array $attrs = []): Book
    {
        return Book::create($attrs + ['title' => 'A Book', 'author' => 'An Author', 'year' => 2000]);
    }

    // ---- routing fix -------------------------------------------------

    public function test_guests_cannot_reach_book_routes(): void
    {
        $book = $this->book();

        $this->get(route('books.create'))->assertRedirect(route('login'));
        $this->post(route('books.store'), ['title' => 'x', 'author' => 'y'])->assertRedirect(route('login'));
        $this->delete(route('books.destroy', $book))->assertRedirect(route('login'));
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_staff_cannot_delete_but_admin_can(): void
    {
        $book = $this->book();

        $this->actingAs($this->user('staff'))->delete(route('books.destroy', $book))->assertForbidden();
        $this->assertDatabaseHas('books', ['id' => $book->id]);

        $this->actingAs($this->user('admin'))->delete(route('books.destroy', $book))->assertRedirect();
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    // ---- feature 1: filter + sort -----------------------------------

    public function test_filter_by_category_and_search_are_combined(): void
    {
        $fiction = Category::create(['name' => 'Fiction']);
        $science = Category::create(['name' => 'Science']);
        $this->book(['title' => 'Dune', 'author' => 'Herbert', 'category_id' => $fiction->id]);
        $this->book(['title' => 'Dune Physics', 'author' => 'Someone', 'category_id' => $science->id]);

        $this->actingAs($this->user())
            ->get(route('books.index', ['search' => 'Dune', 'category' => $fiction->id]))
            ->assertOk()
            ->assertSee('Herbert')
            ->assertDontSee('Dune Physics');
    }

    public function test_sorting_by_year_descending(): void
    {
        $this->book(['title' => 'Older', 'year' => 1950]);
        $this->book(['title' => 'Newer', 'year' => 2020]);

        $this->actingAs($this->user())
            ->get(route('books.index', ['sort' => 'year', 'direction' => 'desc']))
            ->assertSeeInOrder(['Newer', 'Older']);
    }

    public function test_invalid_sort_column_falls_back_safely(): void
    {
        $this->book();

        $this->actingAs($this->user())
            ->get(route('books.index', ['sort' => 'password; DROP TABLE books', 'direction' => 'sideways']))
            ->assertOk();
    }

    public function test_availability_filter(): void
    {
        $out = $this->book(['title' => 'Checked Out']);
        $this->book(['title' => 'On Shelf']);
        $user = $this->user();
        Loan::create(['user_id' => $user->id, 'book_id' => $out->id, 'borrowed_at' => now(), 'due_at' => now()->addDays(14)]);

        $this->actingAs($user)->get(route('books.index', ['status' => 'available']))
            ->assertSee('On Shelf')->assertDontSee('Checked Out');
        $this->actingAs($user)->get(route('books.index', ['status' => 'borrowed']))
            ->assertSee('Checked Out')->assertDontSee('On Shelf');
    }

    // ---- feature 2: borrow / return --------------------------------

    public function test_user_can_borrow_an_available_book(): void
    {
        $user = $this->user();
        $book = $this->book();

        $this->actingAs($user)->post(route('loans.store', $book))->assertRedirect(route('books.show', $book));

        $loan = Loan::first();
        $this->assertSame($user->id, $loan->user_id);
        $this->assertNull($loan->returned_at);
        $this->assertEquals(Loan::LOAN_DAYS, (int) round($loan->borrowed_at->diffInDays($loan->due_at, true)));
        $this->assertFalse($book->fresh()->isAvailable());
    }

    public function test_cannot_borrow_a_book_that_is_already_out(): void
    {
        $book = $this->book();
        $this->actingAs($this->user())->post(route('loans.store', $book));

        $this->actingAs($this->user())->post(route('loans.store', $book))->assertSessionHas('error');
        $this->assertSame(1, Loan::count());
    }

    public function test_borrow_limit_is_enforced(): void
    {
        $user = $this->user();
        for ($i = 0; $i < Loan::MAX_ACTIVE_PER_USER; $i++) {
            $this->actingAs($user)->post(route('loans.store', $this->book(['title' => "B$i"])));
        }

        $extra = $this->book(['title' => 'One too many']);
        $this->actingAs($user)->post(route('loans.store', $extra))->assertSessionHas('error');
        $this->assertSame(Loan::MAX_ACTIVE_PER_USER, Loan::count());
    }

    public function test_return_makes_book_available_again(): void
    {
        $user = $this->user();
        $book = $this->book();
        $this->actingAs($user)->post(route('loans.store', $book));

        $this->actingAs($user)->post(route('loans.return', Loan::first()))->assertSessionHas('success');

        $this->assertNotNull(Loan::first()->returned_at);
        $this->assertTrue($book->fresh()->isAvailable());
    }

    public function test_only_borrower_or_admin_can_return(): void
    {
        $book = $this->book();
        $this->actingAs($this->user())->post(route('loans.store', $book));
        $loan = Loan::first();

        $this->actingAs($this->user())->post(route('loans.return', $loan))->assertForbidden();
        $this->assertNull($loan->fresh()->returned_at);

        $this->actingAs($this->user('admin'))->post(route('loans.return', $loan))->assertSessionHas('success');
        $this->assertNotNull($loan->fresh()->returned_at);
    }

    public function test_my_loans_only_shows_own_loans(): void
    {
        $mine = $this->user();
        $other = $this->user();
        $a = $this->book(['title' => 'Mine']);
        $b = $this->book(['title' => 'Theirs']);
        $this->actingAs($mine)->post(route('loans.store', $a));
        Loan::create(['user_id' => $other->id, 'book_id' => $b->id, 'borrowed_at' => now(), 'due_at' => now()->addDays(14)]);

        $this->actingAs($mine)->get(route('loans.index'))
            ->assertOk()->assertSee('Mine')->assertDontSee('Theirs');
    }

    public function test_day_counts_are_whole_numbers(): void
    {
        $user = $this->user();
        $loan = Loan::create(['user_id' => $user->id, 'book_id' => $this->book()->id, 'borrowed_at' => now(), 'due_at' => now()->addDays(14)]);
        $this->assertSame(14, $loan->daysLeft());
        $this->assertSame(0, $loan->daysOverdue());

        $late = Loan::create(['user_id' => $user->id, 'book_id' => $this->book()->id, 'borrowed_at' => now()->subDays(20), 'due_at' => now()->subDays(6)]);
        $this->assertSame(0, $late->daysLeft());
        $this->assertSame(6, $late->daysOverdue());

        $this->actingAs($user)->get(route('loans.index'))->assertSee('Due in 14 day(s)')->assertSee('Overdue by 6 day(s)');
    }

    // ---- feature 3: dashboard --------------------------------------

    public function test_dashboard_is_admin_only(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->actingAs($this->user('staff'))->get(route('dashboard'))->assertForbidden();
        $this->actingAs($this->user('admin'))->get(route('dashboard'))->assertOk();
    }

    public function test_dashboard_counts_borrowed_and_overdue(): void
    {
        $user = $this->user();
        $ok = $this->book(['title' => 'On Time']);
        $late = $this->book(['title' => 'Very Late']);
        $done = $this->book(['title' => 'Back Home']);
        $this->book(['title' => 'Untouched']);

        Loan::create(['user_id' => $user->id, 'book_id' => $ok->id, 'borrowed_at' => now()->subDay(), 'due_at' => now()->addDays(13)]);
        Loan::create(['user_id' => $user->id, 'book_id' => $late->id, 'borrowed_at' => now()->subDays(30), 'due_at' => now()->subDays(16)]);
        Loan::create(['user_id' => $user->id, 'book_id' => $done->id, 'borrowed_at' => now()->subDays(30), 'due_at' => now()->subDays(16), 'returned_at' => now()->subDays(20)]);

        $this->assertSame(2, Loan::active()->count());
        $this->assertSame(1, Loan::overdue()->count());

        $this->actingAs($this->user('admin'))->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('stats', fn ($s) => $s['books'] === 4 && $s['borrowed'] === 2 && $s['overdue'] === 1 && $s['available'] === 2)
            ->assertSee('Very Late');
    }

    // ---- home page --------------------------------------------------

    public function test_home_page_is_the_library_dashboard_not_the_laravel_intro(): void
    {
        $this->book(['title' => 'Home Shelf Book']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Library System')
            ->assertSee('Books in the catalogue')
            ->assertSee('Home Shelf Book')
            ->assertDontSee('laravel.com/docs');
    }

    public function test_home_page_shows_guest_prompt_and_member_loans(): void
    {
        $this->get('/')->assertSee('Create account')->assertDontSee('Your loans');

        $user = $this->user();
        $book = $this->book(['title' => 'On My Desk']);
        Loan::create(['user_id' => $user->id, 'book_id' => $book->id, 'borrowed_at' => now(), 'due_at' => now()->addDays(14)]);

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('Your loans')
            ->assertSee('On My Desk')
            ->assertDontSee('Create account');
    }

    public function test_home_page_overdue_notice_is_admin_only(): void
    {
        $member = $this->user();
        $book = $this->book();
        Loan::create(['user_id' => $member->id, 'book_id' => $book->id, 'borrowed_at' => now()->subDays(30), 'due_at' => now()->subDays(16)]);

        $this->actingAs($this->user('admin'))->get('/')->assertSee('1 loan overdue');
        $this->actingAs($this->user('staff'))->get('/')->assertDontSee('loan overdue');
    }

    public function test_status_badges_and_navigation_render(): void
    {
        $book = $this->book(['title' => 'Late One']);
        $user = $this->user();
        Loan::create(['user_id' => $user->id, 'book_id' => $book->id, 'borrowed_at' => now()->subDays(30), 'due_at' => now()->subDays(16)]);

        $this->actingAs($user)->get(route('books.index'))->assertSee('badge-late', false)->assertSee('aria-current="page"', false);
        $this->actingAs($user)->get(route('books.show', $book))->assertOk()->assertSee('Overdue');
        $this->actingAs($user)->get(route('books.create'))->assertOk()->assertSee('JPG or PNG');
        $this->actingAs($user)->get(route('books.edit', $book))->assertOk()->assertSee('Save changes');
    }
}

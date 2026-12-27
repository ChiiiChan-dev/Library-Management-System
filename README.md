# Library System

A web-based library management system built with **Laravel 13** for the subject **IT 373**. Staff and members can browse a catalogue of books, borrow and return them, and administrators get an overview of what is on the shelves and what is overdue.

## Author

| | |
|---|---|
| **Name** | Christian D. Espiritu |
| **Program** | BSIT (Bachelor of Science in Information Technology) |
| **Year and section** | 3A |
| **Subject** | IT 373 |

## About the project

This project is built on the provided starter project `3a-it-373-library-system` (by Vienmar Ogrimen). The starter was a book catalogue with logins and two user roles. The activity was to extend it with three new features, which are described below, along with a security fix and a user interface refresh.

## Features

### Provided by the starter project

- Registration, login and logout. New accounts get the `staff` role.
- Two roles: `staff` and `admin`. Only admins can delete books.
- Add, view, edit and delete books (title, author, year, category, optional cover image).
- Book categories.
- Search by title or author, with pagination.

### New features added

**1. Category filter, availability filter and sorting**
The book list can be filtered by category and by availability (available or borrowed), and sorted by title, author or year in either direction. The filters work together with the search box and are kept when moving between pages.

**2. Borrow and return books**
- Any logged-in user can borrow an available book for **14 days**.
- A user can hold at most **3 books** at a time.
- A book that is already out cannot be borrowed by someone else.
- Borrowers return their own books. Admins can return anyone's.
- Each book shows an **Available**, **Borrowed** or **Overdue** badge.
- A **My loans** page lists current and past loans with days left or days overdue.

**3. Admin dashboard** (`/admin/dashboard`, admins only)
Totals for books, available, borrowed, overdue and members; a list of overdue loans with a "Mark returned" button; books per category; and recent borrowing activity.

### Other improvements

- **Security fix:** the book routes were declared twice, which made create, edit, update and delete reachable without logging in. Book pages now require a login, and deleting requires an admin.
- **New home page:** the default Laravel welcome page was replaced with a library dashboard showing catalogue statistics, recently added books, categories, the user's own loans and, for admins, an overdue notice.
- **UI polish:** a small stylesheet on top of Pico CSS with a consistent colour scheme, status badges, styled messages, a cleaner book list, shared create and edit forms with field errors, confirmation before deleting, and a placeholder when a book has no cover.
- **Tests:** feature tests for the new behaviour (`tests/Feature`).

## Who can do what

| Page | Guest | Staff | Admin |
|---|:---:|:---:|:---:|
| Home | Yes | Yes | Yes |
| Browse, view, add and edit books | No | Yes | Yes |
| Borrow and return own books, My loans | No | Yes | Yes |
| Delete books | No | No | Yes |
| Return anyone's loan | No | No | Yes |
| Admin dashboard | No | No | Yes |

## Tech stack

- PHP 8.3 or newer
- Laravel 13
- SQLite
- Blade templates
- Pico CSS (included in `public/css`, no Node.js build step needed)

## Getting started

Requirements: PHP 8.3+ and [Composer](https://getcomposer.org/).

```bash
# 1. Install dependencies
composer install

# 2. Create your environment file and app key
cp .env.example .env          # on Windows PowerShell: copy .env.example .env
php artisan key:generate

# 3. Create the SQLite database file if it does not exist
#    (macOS/Linux: touch database/database.sqlite)
#    (Windows PowerShell: New-Item database/database.sqlite)

# 4. Create the tables and sample data (books, categories, users, loans)
php artisan migrate --seed

# 5. Make uploaded cover images reachable
php artisan storage:link

# 6. Run the app
php artisan serve
```

Then open <http://127.0.0.1:8000>.

If you already have a database from the starter project, run `php artisan migrate` to add the new `loans` table. Add `--seed` (or run `php artisan db:seed --class=LoanSeeder`) if you want sample loans on the dashboard.

## Demo accounts

These are created by the seeder and are for local testing only.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |
| Staff | `staff@example.com` | `password` |

Accounts created through the registration form get the `staff` role.

## Running the tests

```bash
php artisan test
```

## Project structure (new and changed parts)

```
app/Http/Controllers/
    HomeController.php          home page
    BookController.php          book CRUD, filtering and sorting
    LoanController.php          borrow, return, My loans
    DashboardController.php     admin dashboard
app/Models/Loan.php             loan model (active, overdue, days left)
database/migrations/            create_loans_table
database/seeders/LoanSeeder.php sample loans
resources/views/                home, books, loans, dashboard, partials
public/css/app.css              custom styles
routes/web.php                  routes and access rules
tests/Feature/                  feature tests
```

## Credits

- Starter project `3a-it-373-library-system` by Vienmar Ogrimen, provided for the IT 373 activity.
- New features, security fix and UI changes by Christian D. Espiritu (BSIT 3A).
- [Pico CSS](https://picocss.com/) for the base styling.

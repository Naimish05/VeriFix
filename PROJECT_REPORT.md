# IT Support & Bug Tracker — Project Report

## 1. Project Overview
The **IT Support & Bug Tracker** is a Laravel web application for logging, tracking, filtering, and managing software, hardware, and network issues/bugs. Authenticated users can create tickets, view summary statistics by status, filter tickets, and update or delete their own tickets.

---

## 2. Tech Stack
- **Backend**: PHP `^8.3` (tested on `8.3.6`), Laravel Framework `^13.17` (`13.46.0`)
- **Authentication**: Laravel Breeze `^2.4`
- **Database**: MySQL (`bug-tracker`)
- **Frontend**: Blade Templates, Tailwind CSS (`@tailwindcss/vite` `^4.0.0`, `@tailwindcss/forms` `^0.5.2`), Alpine.js `^3.4.2`, Vite `^8.0.0`
- **Testing & Dev Tooling**: PHPUnit `^12.5.12`, Laravel Pint `^1.27`, Laravel Boost `^2.10`

---

## 3. Application Architecture

### 3.1 Routes (`routes/web.php`)
| Method / URI | Name | Middleware | Action |
| :--- | :--- | :--- | :--- |
| `GET /` | — | `web` | Renders `welcome` view |
| `GET /dashboard` | `dashboard` | `auth`, `verified` | Redirects to `tickets.index` |
| `GET/PATCH/DELETE /profile` | `profile.*` | `auth` | `ProfileController` (`edit`, `update`, `destroy`) |
| `Resource /tickets` | `tickets.*` | `auth` | `TicketController` (`index`, `create`, `store`, `edit`, `update`, `destroy`) |

### 3.2 Database Schema (`database/migrations/2026_12_09_154456_create_tickets_table.php`)
**`Tickets` Table:**
| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` (PK) | Auto-increment |
| `user_id` | `bigint unsigned` (FK) | References `users.id` (`onDelete('cascade')`) |
| `Title` | `varchar(255)` | Ticket title |
| `Description` | `text` | Detailed issue description |
| `Category` | `varchar(255)` | `Software`, `Hardware`, `Network` |
| `Priority` | `varchar(255)` | `Low`, `Medium`, `High` (default: `Low`) |
| `Status` | `varchar(255)` | `Open`, `In Progress`, `Resolved` (default: `Open`) |

*(Note: Standard Laravel `users`, `cache`, and `jobs` tables are also included.)*

### 3.3 Models
- **`App\Models\User`** (`app/Models/User.php`):
  - `tickets()` (`hasMany(Ticket::class)`)
- **`App\Models\Ticket`** (`app/Models/Ticket.php`):
  - Bound to table `Tickets` with `public $timestamps = false`
  - Fillable: `user_id`, `Title`, `Description`, `Category`, `Priority`, `Status`
  - `user()` (`belongsTo(User::class)`)

### 3.4 Controller & Views
- **`App\Http\Controllers\TicketController`** (`app/Http/Controllers/TicketController.php`):
  - `index`: Fetches tickets with `user` eager-loaded, ordered by `id` descending; supports filtering by `Status`; calculates `$stats` (`total`, `open`, `in_progress`, `resolved`).
  - `create` / `store`: Validates `Title`, `Description`, `Category` (`in:Software,Hardware,Network`), `Priority` (`in:Low,Medium,High`) and creates a ticket with `Status = 'Open'`.
  - `edit` / `update` / `destroy`: Enforces ownership via `authorizeOwner()` (`abort_if($ticket->user_id !== Auth::id(), 403)`), validates fields including `Status` (`in:Open,In Progress,Resolved`), and updates or deletes the ticket.
- **Blade Views** (`resources/views/tickets/`):
  - `index.blade.php`: Summary cards, `Status` filter dropdown, ticket table with owner-only `Edit` / `Delete` actions.
  - `create.blade.php`: Ticket creation form with `old()` and `@error` feedback.
  - `edit.blade.php`: Ticket update form with `old()` and `@error` feedback.

---

## 4. Issues Identified & Resolved
1. **Missing `created_at` Column Error**: Disabled Eloquent timestamps (`$timestamps = false`) on `Ticket` and changed `latest()` to `latest('id')` in `TicketController@index`.
2. **Attribute & Form Casing Mismatch**: Standardized all ticket attributes, form inputs, validation rules, and filter keys to PascalCase (`Title`, `Description`, `Category`, `Priority`, `Status`).
3. **Broken `User::tickets()` Relationship**: Fixed `Tickets::class` to `Ticket::class` in `app/Models/User.php`.
4. **Missing `show()` Route Handler**: Excluded unused `show` route in `routes/web.php` (`->except(['show'])`).
5. **Authorization (IDOR) & Validation**: Added owner-only authorization checks on `edit`, `update`, and `destroy`, plus `in:...` validation rules and `old()`/`@error` form handling.
6. **Summary Cards & Migration Casing**: Passed `$stats` from `TicketController@index` to `index.blade.php` and fixed `Schema::dropIfExists('Tickets')` in the migration `down()` method.
7. **Localization Cleanup**: Replaced Gujarati placeholder text in `create.blade.php` with English placeholders.

---

## 5. Testing Status
- **`php artisan test`**: **25 passed** (61 assertions) — covers the default Laravel Breeze authentication, profile, and example test suites.
- **Gap**: No custom feature tests exist yet for `TicketController` CRUD, validation, filtering, or authorization.

---

## 6. Recommended Next Steps (For QA & Portfolio)
1. **Automated Feature Tests**: Add `tests/Feature/TicketTest.php` covering ticket creation, validation failures, `Status` filtering, and `403` ownership checks.
2. **Manual QA Documentation**: Add a `TEST_CASES.md` documenting positive, negative, boundary, and security test cases.
3. **E2E Browser Tests**: Add Playwright or Laravel Dusk tests for full user flows (Login → Create → Filter → Edit → Delete).
4. **QA-Focused Enhancements**: Add a ticket detail view (`show.blade.php`), `Steps to Reproduce` / `Expected Result` / `Actual Result` fields, `Severity`, comments/activity log, and search/pagination.
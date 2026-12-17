<p align="center">
  <img src="public/images/logo-light.png" width="120" alt="VeriFix Logo" />
</p>

<h1 align="center">VeriFix — IT Support & QA Bug Tracker</h1>

<p align="center">
  A role-aware IT Support &amp; QA Bug Tracking web application built with <strong>Laravel 12</strong>, <strong>Bootstrap 5</strong>, <strong>Alpine.js</strong>, and <strong>MySQL</strong>.
</p>

---

## Overview

**VeriFix** streamlines bug reporting, triage, developer assignment, and QA verification in a unified workspace. It enforces strict server-side Role-Based Access Control (RBAC), records automatic audit logs for every ticket change, and delivers a responsive, zero-refresh UI with full Light &amp; Dark mode support.

---

## Key Features

- **Role-Based Access Control (RBAC):** Dedicated permissions and tailored views for **Admin**, **Developer**, and **Reporter** roles.
- **Analytics Dashboard:** Display-only KPI summary cards (`Total`, `Open`, `In Progress`, `Resolved`), resolution rate, Priority &amp; Category breakdowns, and a live activity feed.
- **Zero-Refresh Ticket Workspace:**
  - Live search by ticket `Title` and multi-filter support (`Status`, `Priority`, `Category`, `Assigned to Me`) with AJAX pagination.
  - Blurred modal workflows for **Create Ticket**, **Edit Ticket**, and **Quick-View Ticket Details**.
  - Automatic audit timeline entries whenever `Status`, `Priority`, or `Assigned Developer` changes, alongside QA retest comments.
- **Role-Specific Tools:**
  - **Admin:** Manage all tickets, assign developers, manage users &amp; roles, and add/delete dynamic categories.
  - **Developer:** View all tickets, filter `Assigned to Me`, use the Triage Board, and update `Status` (`Open` → `In Progress` → `Resolved`) on assigned tickets.
  - **Reporter:** Create new tickets, manage only their own reported tickets, track personal activity, and access QA reporting guidelines.
- **Light &amp; Dark Mode:** Instant theme toggle persisted in `localStorage`, complete with theme-aware brand logos (`logo-light.png` / `logo-dark.png`) and favicons.
- **Automated Test Coverage:** Covered by **57 PHPUnit feature tests** (**262 assertions**).

---

## Role Permissions

| Capability | Admin | Developer | Reporter |
| :--- | :---: | :---: | :---: |
| View tickets | All tickets | All tickets | Own tickets only |
| Create tickets | Yes | Yes | Yes |
| Edit `Title`, `Description`, `Category`, `Priority` | Any ticket | No (`403`) | Own tickets only |
| Update `Status` (`Open` / `In Progress` / `Resolved`) | Any ticket | Assigned tickets only | Own tickets only |
| Assign developer | Yes | No | No |
| Delete tickets | Any ticket | No (`403`) | Own tickets only |
| Post comments &amp; retest notes | Yes | Yes | Yes |
| Manage users &amp; categories | Yes | No (`403`) | No (`403`) |

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 12
- **Database:** MySQL
- **Frontend:** Blade, Bootstrap 5, Alpine.js, Vite
- **Testing:** PHPUnit

---

## Local Setup

1. **Clone the repository**
   ```bash
   git clone <your-repo-url>
   cd bug-tracker
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. **Run migrations and seed sample data**
   ```bash
   php artisan migrate --seed
   ```

5. **Build frontend assets &amp; start the server**
   ```bash
   npm run build
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## Seeded Test Accounts

All seeded accounts use the password: `password`

| Role | Name | Email |
| :--- | :--- | :--- |
| **Admin** | Admin | `admin@tracker.com` |
| **Developer** | Developer | `dev@tracker.com` |
| **Developer** | Developer Two | `dev2@tracker.com` |
| **Reporter** | Reporter | `user@tracker.com` |
| **Reporter** | Reporter Two | `user2@tracker.com` |
| **Reporter** | Reporter Three | `user3@tracker.com` |

---

## Running Tests

```bash
php artisan test
```

Current test suite status: **57 passed (262 assertions)**.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

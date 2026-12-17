# VeriFix — IT Support & QA Bug Tracker (Project Report)

## 1. Project Overview
**VeriFix** is a role-aware IT Support &amp; QA Bug Tracking web application built with **Laravel 13**, **Bootstrap 5**, **Alpine.js**, and **MySQL**. It streamlines the full defect lifecycle—from structured bug reporting and screenshot attachments to developer triage, audit logging, and QA retest/reopen workflows—while enforcing strict server-side authorization via `TicketPolicy`.

---

## 2. Tech Stack
- **Backend:** PHP `^8.3` (tested on `8.3.6`), Laravel Framework `^13.17` (`13.46.0`)
- **Database:** MySQL (`bug-tracker`)
- **Frontend:** Blade Templates, Bootstrap 5, Alpine.js, Vite
- **Testing:** PHPUnit (**57 passed**, **262 assertions**)

---

## 3. Application Architecture

### 3.1 Routes (`routes/web.php`)
| Method / URI | Name | Middleware | Action |
| :--- | :--- | :--- | :--- |
| `GET /` | — | `web` | Renders `welcome` landing page |
| `GET /dashboard` | `dashboard` | `auth`, `verified` | `DashboardController@index` |
| `GET/PATCH/DELETE /profile` | `profile.*` | `auth` | `ProfileController` (`edit`, `update`, `destroy`) |
| `Resource /tickets` | `tickets.*` | `auth` | `TicketController` (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) |
| `POST /tickets/{ticket}/reopen` | `tickets.reopen` | `auth` | `TicketController@reopen` |
| `POST /tickets/{ticket}/comments` | `tickets.comments.store` | `auth` | `TicketController@storeComment` |
| `GET /users`, `PATCH /users/{user}/role` | `users.*` | `auth` | `UserController` (`index`, `updateRole`) — Admin only |
| `GET/POST/DELETE /categories` | `categories.*` | `auth` | `CategoryController` (`index`, `store`, `destroy`) — Admin only |
| `GET /developer/assigned`, `/developer/board` | `developer.*` | `auth` | `DeveloperController` (`assigned`, `board`) — Developer only |
| `GET /my-activity`, `/bug-guide` | `reporter.*` | `auth` | `ReporterController` (`activity`, `guide`) — Reporter only |

### 3.2 Database Schema
- **`users`**: Standard Laravel user columns + `role` (`'admin'`, `'developer'`, `'reporter'`, default `'reporter'`).
- **`Tickets`** (`$timestamps = false`):
  - `id` (PK), `user_id` (FK → `users.id`), `assigned_to` (nullable FK → `users.id`)
  - `Title`, `Description`, `Category`, `Priority` (`Low`, `Medium`, `High`), `Status` (`Open`, `In Progress`, `Resolved`)
  - **Structured QA Fields:** `environment`, `steps_to_reproduce`, `expected_result`, `actual_result` (all nullable)
  - **Attachments:** `attachment_path`, `attachment_name` (nullable, stored on `public` disk)
- **`ticket_comments`**: `id`, `ticket_id` (FK → `Tickets.id`, cascade delete), `user_id` (FK → `users.id`), `comment`, timestamps.
- **`categories`**: Dynamic ticket categories managed by Admins (`Software`, `Hardware`, `Network`, `UI/UX`, `Database`, `Security`, `Performance`, `Other`).

### 3.3 Authorization (`App\Policies\TicketPolicy`)
| Capability | Admin | Developer | Reporter |
| :--- | :---: | :---: | :---: |
| View &amp; Comment | All tickets | All tickets | Own tickets only |
| Create Ticket | Yes | Yes | Yes |
| Edit Content / QA Fields / Attachments | Any ticket | No (`Status` only) | Own tickets only |
| Update `Status` | Any ticket | Assigned tickets only | Own tickets only |
| Assign Developer | Yes | No | No |
| Reopen (`Resolved` → `In Progress`) | Any ticket | No (`403`) | Own tickets only |
| Delete Ticket | Any ticket | No (`403`) | Own tickets only |

---

## 4. Key Implemented Features
1. **Zero-Refresh AJAX Ticket Workspace:** Live search by `Title`, multi-filter (`Status`, `Priority`, `Category`, `Assigned to Me`), pagination, and blurred modals for Create, Quick-View Details, and Edit.
2. **Screenshot &amp; File Attachments:** Supports image previews (`.png`, `.jpg`, `.jpeg`, `.gif`, `.webp`) and document/log downloads (`.pdf`, `.txt`, `.log`, `.zip`, max 5 MB) with automatic storage cleanup on replace, remove, or ticket deletion.
3. **Structured QA Fields:** Optional *Environment*, *Steps to Reproduce*, *Expected Result*, and *Actual Result* sections in ticket creation, editing, modal quick-view, and full detail page.
4. **Reopen Workflow &amp; Audit Timeline:** Admins and owning Reporters can reopen `Resolved` tickets back to `In Progress` with an optional retest-failure reason; all status, priority, assignee, and reopen transitions are automatically logged in `ticket_comments`.
5. **Light &amp; Dark Mode Branding:** Custom **VeriFix** theme with `localStorage` persistence, theme-aware brand logos (`logo-light.png` / `logo-dark.png`), and favicons.

---

## 5. Testing Status
- **`php artisan test`**: **57 passed (262 assertions)**.
- **`TicketSystemTest.php`** verifies:
  - Guest redirects &amp; authentication
  - Reporter IDOR protection &amp; ownership boundaries
  - Developer assigned-only `Status` updates &amp; `403` restrictions
  - Admin full CRUD, assignment, and reopen access
  - Search &amp; multi-filter query behavior
  - File attachment upload, MIME validation, and storage cleanup
  - Structured QA fields creation &amp; role-based editing
  - Reopen workflow (`Resolved` → `In Progress`), timeline logging, and `422` non-resolved guard

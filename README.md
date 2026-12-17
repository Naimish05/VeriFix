<div align="center">

  <img src="public/images/logo-light.png" alt="VeriFix Logo" width="140" style="border-radius: 16px; margin-bottom: 16px;" />

  # 🛠️ VeriFix

  **A Role-Aware IT Support &amp; QA Bug Tracking Platform**

  *Track, triage, assign, and verify defects with structured QA workflows, audit timelines, and zero-refresh speed.*

  <br />

  [![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
  [![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
  [![Alpine.js](https://img.shields.io/badge/Alpine.js-3-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=black)](https://alpinejs.dev/)
  [![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
  [![PHPUnit](https://img.shields.io/badge/Tests-57_Passed-0D9488?style=for-the-badge&logo=checkmarx&logoColor=white)](tests/Feature/TicketSystemTest.php)
  [![License](https://img.shields.io/badge/License-MIT-blue.svg?style=for-the-badge)](LICENSE)

</div>

---

## 📖 Overview

**VeriFix** is a full-stack, role-aware IT Support &amp; QA Bug Tracker built with **Laravel 13**, **Bootstrap 5**, **Alpine.js**, and **MySQL**. Designed around real-world QA and engineering workflows, VeriFix combines strict server-side Role-Based Access Control (`TicketPolicy`), zero-refresh AJAX modals, screenshot/file attachments, structured QA reproduction fields, an automatic audit timeline, and a polished Light &amp; Dark mode interface.

---

## ✨ Features

### 🧑‍💻 QA &amp; Ticket Workspace
- **Zero-Refresh AJAX Operations**: Search by ticket title, filter by `Status`, `Priority`, `Category`, or `Assigned to Me`, paginate, and create/edit/reopen tickets without full page reloads.
- **Structured QA Bug Fields**: Capture optional *Environment* (Browser/OS/Build), *Steps to Reproduce*, *Expected Result*, and *Actual Result* directly in ticket forms and detail views.
- **Screenshot &amp; File Attachments**: Upload bug screenshots (`.png`, `.jpg`, `.jpeg`, `.gif`, `.webp`) or logs/archives (`.pdf`, `.txt`, `.log`, `.zip`, max 5 MB) with inline image previews and automatic storage cleanup.
- **Reopen Workflow (`Resolved` ➔ `In Progress`)**: Admins and owning Reporters can reopen `Resolved` tickets when QA retesting fails, with an optional failure reason.
- **Automatic Audit Timeline**: Every `Status`, `Priority`, `Assignee`, and `Reopen` transition is logged automatically alongside QA retest comments.

### 🛡️ Role-Based Access Control (`TicketPolicy`)
- **Admin**: Full workspace control—view, edit, assign developers, reopen, and delete any ticket; manage user roles (`/users`); and add/remove dynamic categories (`/categories`).
- **Developer**: View all tickets, filter `Assigned to Me`, use the Triage Board (`/developer/board`), and update `Status` (`Open` ➔ `In Progress` ➔ `Resolved`) on assigned tickets.
- **Reporter**: Report bugs with QA details and attachments, manage only their own tickets, reopen failed fixes, track personal activity (`/my-activity`), and reference QA guidelines (`/bug-guide`).

### 🎨 Modern UI &amp; Theme System
- **Analytics Dashboard**: Display-only KPI summary cards, resolution rate, Priority &amp; Category breakdowns, and a live recent activity feed.
- **Light &amp; Dark Mode**: Instant theme toggle persisted in `localStorage`, complete with theme-aware brand logos (`logo-light.png` / `logo-dark.png`) and favicons.

---

## 🛠️ Tech Stack

| Layer | Technology | Description |
|---|---|---|
| **Backend Framework** | [Laravel 13](https://laravel.com/) | Routing, Eloquent ORM, `TicketPolicy` authorization, and Storage |
| **Language** | [PHP 8.3+](https://www.php.net/) | Typed controllers, models, and strict validation |
| **Frontend Styling** | [Bootstrap 5](https://getbootstrap.com/) | Responsive layout, tables, cards, badges, and theme tokens |
| **Interactivity** | [Alpine.js](https://alpinejs.dev/) | Zero-refresh AJAX modals, live filters, and theme toggling |
| **Build Tool** | [Vite 8](https://vitejs.dev/) | Fast asset bundling for CSS and JS |
| **Database** | [MySQL](https://www.mysql.com/) | Relational storage for users, tickets, comments, and categories |
| **Testing** | [PHPUnit](https://phpunit.de/) | **57 feature tests** (**262 assertions**) verifying RBAC &amp; workflows |

---

## 📁 Project Structure

```text
bug-tracker/
├── app/
│   ├── Http/Controllers/
│   │   ├── CategoryController.php    # Dynamic category management (Admin)
│   │   ├── DashboardController.php   # KPI stats, breakdowns & activity feed
│   │   ├── DeveloperController.php   # Assigned tickets & triage board
│   │   ├── ProfileController.php     # Profile, password & account deletion
│   │   ├── ReporterController.php    # Reporter activity & QA bug guide
│   │   ├── TicketController.php      # CRUD, filters, attachments, reopen & comments
│   │   └── UserController.php        # User listing & role management (Admin)
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Ticket.php
│   │   ├── TicketComment.php
│   │   └── User.php
│   └── Policies/
│       └── TicketPolicy.php          # Centralized RBAC ticket authorization
├── database/
│   ├── migrations/                   # Users, Tickets, Categories, Comments, QA & Attachment fields
│   └── seeders/
│       └── DatabaseSeeder.php        # Seeds Admin, Developers, Reporters & sample tickets
├── public/
│   ├── images/                       # Theme-aware logos (logo-light.png, logo-dark.png)
│   ├── favicon.ico
│   └── robots.txt
├── resources/
│   ├── css/app.css                   # Light/Dark CSS variables & custom component styles
│   ├── js/app.js                     # Bootstrap 5 & Alpine.js setup
│   └── views/
│       ├── auth/                     # Login, Register, Password Reset & Verification
│       ├── components/               # Reusable Blade components (brand-logo, etc.)
│       ├── developer/                # Developer assigned view & Kanban triage board
│       ├── layouts/                  # App, Guest & Sidebar navigation layouts
│       ├── profile/                  # Profile & password settings
│       ├── reporter/                 # Reporter activity & bug reporting guide
│       ├── tickets/                  # Ticket workspace, modals, table partial & show view
│       ├── users/ & categories/      # Admin management portals
│       └── welcome.blade.php         # Landing page
├── routes/
│   └── web.php                       # Web & authenticated resource routes
├── tests/
│   └── Feature/
│       └── TicketSystemTest.php      # Comprehensive RBAC, attachment, QA & reopen tests
├── .env.example                      # Environment variable template
├── composer.json                     # PHP dependencies
├── package.json                      # Frontend dependencies & scripts
└── vite.config.js                    # Vite build configuration
```

---

## 🚀 Getting Started

Follow these instructions to get a local copy running on your machine.

### Prerequisites

- **PHP 8.3+** &amp; **Composer**
- **Node.js 18+** &amp; **npm**
- **MySQL 8+**

---

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/<your-username>/bug-tracker.git
   cd bug-tracker
   ```

2. **Install backend &amp; frontend dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment Variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bug-tracker
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

4. **Initialize Database, Storage Link &amp; Sample Data:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build Assets &amp; Start the Development Server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

---

## 🗄️ Database Architecture

- **`users`**: Stores user profiles, credentials, and role (`admin`, `developer`, `reporter`).
- **`Tickets`**: Stores `Title`, `Description`, `Category`, `Priority`, `Status`, `user_id`, `assigned_to`, structured QA fields (`environment`, `steps_to_reproduce`, `expected_result`, `actual_result`), and attachments (`attachment_path`, `attachment_name`).
- **`ticket_comments`**: Stores manual QA retest notes and automatic audit log entries (`Status`, `Priority`, `Assignee`, `Reopen` changes).
- **`categories`**: Stores dynamic ticket categories managed by Admins.

---

## 📜 Available Scripts

| Command | Action |
|---|---|
| `php artisan serve` | Starts the local Laravel development server |
| `npm run dev` | Starts Vite with Hot Module Replacement (HMR) |
| `npm run build` | Bundles production CSS &amp; JS into `public/build/` |
| `php artisan test` | Runs the PHPUnit test suite (**57 passed / 262 assertions**) |
| `php artisan migrate --seed` | Runs database migrations and seeds test accounts &amp; sample tickets |

---

## 🔒 Seeded Test Accounts

All seeded accounts use the password: **`password`**

| Role | Name | Email |
|---|---|---|
| **Admin** | Admin | `admin@tracker.com` |
| **Developer** | Developer | `dev@tracker.com` |
| **Developer** | Developer Two | `dev2@tracker.com` |
| **Reporter** | Reporter | `user@tracker.com` |
| **Reporter** | Reporter Two | `user2@tracker.com` |
| **Reporter** | Reporter Three | `user3@tracker.com` |

---

## 🤝 Contributing

Contributions are welcome! If you would like to improve **VeriFix**:
1. Fork the Project (`git checkout -b feature/AmazingFeature`)
2. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
3. Push to the Branch (`git push origin feature/AmazingFeature`)
4. Open a Pull Request

---

## 📄 License

This project is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).

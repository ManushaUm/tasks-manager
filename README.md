# Task Management System

A clean, modern task management web application built with **Laravel 13**, **MySQL**, **Tailwind CSS v4**, and **Blade**. Users can register or sign in, organize personal tasks across **Table** and **Kanban Board** views, filter in real time, and manage tasks through accessible modal dialogs with soft-delete undo support.

---

## Table of Contents

- [About the Application](#about-the-application)
- [Key Features](#key-features)
- [Tech Stack & Requirements](#tech-stack--requirements)
- [Database Structure](#database-structure)
- [Installation & Setup](#installation--setup)
- [How to Use the App](#how-to-use-the-app)
- [Implementation Decisions, UX Refinements & Assumptions](#implementation-decisions-ux-refinements--assumptions)
- [Testing & Code Quality](#testing--code-quality)
- [Developer Documentation](#developer-documentation)

---

## About the Application

This project is a server-rendered Laravel task workspace designed for speed, clarity, and low complexity. Rather than adding heavy client-side frameworks, it pairs standard Laravel controllers, Form Requests, Eloquent scopes, and Policies with Tailwind CSS v4, native HTML `<dialog>` modals, and Laravel Blade fragments for realtime search and filtering.

Every task is owned by a single user and protected at both the query level and policy level (`TaskPolicy`), ensuring strict isolation between accounts.

---

## Key Features

- **User Authentication:** Sign Up (`Create Account`), Sign In (with Remember Me and rate-limited login protection), and Sign Out.
- **Task Overview Cards:** Live summary counts for `Total Tasks`, `Pending`, `In Progress`, and `Completed` that also act as one-click status filter shortcuts.
- **Table & Kanban Board Views:** Switch seamlessly between a paginated 10-per-page Table view and a 3-column Kanban Board (`Pending`, `In Progress`, `Completed`) ordered by priority (`High` > `Medium` > `Low`) and recency.
- **Priority & Tags:** Categorize tasks with `High`, `Medium`, or `Low` priority badges and optional custom tags (with autocomplete suggestions and one-click tag chip filtering).
- **Realtime Search & Filtering:** Search by title or description (`200ms` debounced) and filter by status, priority, or tag without full page reloads or losing input focus.
- **Read-Only View Task Dialog:** Click any table row or Kanban card to inspect the full title, full description, metadata, and quick Edit/Delete actions.
- **Modal Create / Edit & Inline Status Change:** Create or edit tasks in a centered `<dialog>` modal with live character counting (`0 / 255`), or update status directly from any row/card dropdown with a confirmation dialog.
- **Delete Confirmation & Undo:** Soft-deleting a task shows a flash banner with a CSRF-protected **Undo** button to restore it immediately.

---

## Tech Stack & Requirements

- **PHP:** `^8.3` (tested on PHP `8.5`)
- **Framework:** Laravel `^13.17`
- **Database:** MySQL (or SQLite for in-memory test runs)
- **Frontend:** Vite `^8.0`, Tailwind CSS `^4.0` (`@tailwindcss/vite`), Blade templates
- **Testing & Formatting:** Pest `^5.3`, Laravel Pint `^1.27`
- **Node.js & npm:** Required to compile Tailwind CSS and Vite assets

---

## Database Structure

The application uses two primary domain tables (`users` and `tasks`) in a **one-to-many** relationship (`users.id` -> `tasks.user_id` with `ON DELETE CASCADE`), alongside Laravel's standard `sessions`, `cache`, `jobs`, and `password_reset_tokens` support tables.

### Relationship Overview

```text
users (1) ────────< (many) tasks
```

### `users` Table

| Column                     | Type              | Constraints / Notes          |
| -------------------------- | ----------------- | ---------------------------- |
| `id`                       | `bigint unsigned` | Primary key, auto-increment  |
| `name`                     | `varchar(255)`    | Required user full name      |
| `email`                    | `varchar(255)`    | Required, unique             |
| `email_verified_at`        | `timestamp`       | Nullable                     |
| `password`                 | `varchar(255)`    | Hashed via Eloquent cast     |
| `remember_token`           | `varchar(100)`    | Nullable                     |
| `created_at`, `updated_at` | `timestamp`       | Nullable Eloquent timestamps |

### `tasks` Table

| Column                     | Type              | Constraints / Notes                                         |
| -------------------------- | ----------------- | ----------------------------------------------------------- |
| `id`                       | `bigint unsigned` | Primary key, auto-increment                                 |
| `user_id`                  | `bigint unsigned` | Foreign key -> `users.id` (cascade on delete)               |
| `title`                    | `varchar(255)`    | Required task title (max 255 characters)                    |
| `description`              | `text`            | Nullable task notes                                         |
| `status`                   | `varchar(32)`     | Default `'Pending'` (`Pending`, `In Progress`, `Completed`) |
| `priority`                 | `varchar(16)`     | Default `'Medium'` (`High`, `Medium`, `Low`)                |
| `tag`                      | `varchar(50)`     | Nullable category label (e.g., `Backend`, `Frontend`)       |
| `created_at`, `updated_at` | `timestamp`       | Nullable Eloquent timestamps                                |
| `deleted_at`               | `timestamp`       | Nullable soft-delete timestamp for Undo/Restore             |

**Indexes on `tasks`:**

- `['user_id', 'status']` (supports user-scoped status counts and status filtering)
- `['user_id', 'created_at']` (supports chronological ordering)
- `['user_id', 'deleted_at']` (supports soft-delete filtering)
- `['user_id', 'priority']` (supports priority filtering and ranking)
- `['user_id', 'tag']` (supports tag filtering)

---

## Installation & Setup

1. **Install PHP and JavaScript dependencies**

    ```bash
    composer install
    npm install
    ```

2. **Configure environment and database**

    Copy `.env.example` to `.env` if needed, generate the app key, and update your MySQL connection settings:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    Example `.env` database settings:

    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=task_management
    DB_USERNAME=root
    DB_PASSWORD=your_password
    ```

3. **Run migrations and seed sample data**

    ```bash
    php artisan migrate
    php artisan db:seed
    ```

4. **Build frontend assets**

    ```bash
    npm run build
    ```

    For active local development with Vite hot reloading and Laravel server:

    ```bash
    composer run dev
    ```

    If using Laravel Herd, open the site via your configured Herd URL (or `http://localhost:8000` when running `php artisan serve` / `composer run dev`).

---

## How to Use the App

### 1. Sign In or Create an Account

- Visit `/login` to sign in, or `/register` to create a new account.
- To explore immediately with pre-populated tasks, sign in using the seeded demo account:
    - **Email:** `alex@taskmanager.app`
    - **Password:** `password`

### 2. Browse & Switch Views (`Table` vs `Board`)

- After signing in, you land on `/tasks` (**My Tasks**).
- Use the **Table / Board** toggle in the toolbar to switch between:
    - **Table View:** Paginated at 10 tasks per page with columns for Task (title + tag), Priority, Status dropdown, Created Date, and Actions.
    - **Board View:** A 3-column Kanban board grouped into `Pending`, `In Progress`, and `Completed`, ordered by priority (`High`, `Medium`, `Low`).

### 3. Search & Filter in Real Time

- Type in the search box to filter tasks by title or description in real time.
- Narrow results using the **Status** (Table view), **Priority**, or **Tag** dropdowns.
- Click any **Overview Stat Card** (`Pending`, `In Progress`, `Completed`, `Total Tasks`) or any **Tag Chip** on a task for one-click filtering.
- When any filter is active, click **Clear filters** to reset everything.

### 4. View, Create, Edit & Update Status

- **View Task:** Click any table row, Kanban card, or task title to open the read-only **Task Details** modal with the full description and timestamps.
- **Create Task:** Click **Create Task** in the header, enter a title (up to 255 chars), optional description, status, priority, and optional tag, then click **Save Task**.
- **Edit Task:** Click the pencil (`edit`) icon on a row/card or **Edit Task** inside the View modal, modify the fields, and click **Update Task**.
- **Quick Status Change:** Use the colored pill status dropdown directly on any table row or Kanban card and confirm the change in the confirmation dialog.

### 5. Delete & Undo

- Click the trash (`delete`) icon on a row/card (or **Delete** inside the View modal) and confirm in the **Delete Task?** dialog.
- Immediately after deletion, a green notification banner appears at the top with an **Undo** button to restore the deleted task.

---

## Implementation Decisions, UX Refinements & Assumptions

### Key Implementation Decisions

- **Server-Rendered Blade + Native `<dialog>` + Blade Fragments:** Built with standard Laravel controllers, Blade views, and native HTML `<dialog>` modals rather than adding an SPA framework or Livewire. Realtime search, filtering, pagination, and Table/Board switching use `fetch()` with `@fragment('task-results')` so the search input stays mounted and never loses focus.
- **PHP Backed Enums over SQL `ENUM`:** `status` and `priority` are stored as `VARCHAR` columns and cast to `App\Enums\TaskStatus` and `App\Enums\TaskPriority`, keeping migrations portable across MySQL and SQLite while maintaining strict type safety in PHP.
- **Unified `tasks.index` Controller for Table & Kanban Views:** Both `?view=table` (10-per-page paginated) and `?view=board` (3-column Kanban) share one endpoint, one grouped `COUNT(*)` query for overview stats, and priority-ranked sorting (`High` -> `Medium` -> `Low`, then newest first).
- **Soft Deletes for Undo (`tasks.restore`):** Using Laravel's `SoftDeletes` preserves original task IDs and timestamps when a task is deleted, allowing a CSRF-protected `PATCH` **Undo** button in the flash banner to restore the record safely.
- **Layered Validation & Authorization:** Input rules live in dedicated Form Requests (`StoreTaskRequest`, `UpdateTaskRequest`, `UpdateTaskStatusRequest`, `LoginRequest`, `StoreRegisteredUserRequest`), and `TaskPolicy` enforces owner-only access on updates, deletions, status changes, and restores.

### UX Refinements

- **Read-Only View Task Dialog:** Clicking any row, Kanban card, or task title opens a read-only **Task Details** modal with the full description and timestamps (plus quick **Edit Task** and **Delete** buttons) rather than jumping straight into edit mode.
- **Inline Status Dropdown with Confirmation:** Status can be changed directly from any row or Kanban card via a color-coded pill dropdown; a confirmation dialog prevents accidental changes and reverts the dropdown if cancelled.
- **One-Click Stat & Tag Shortcuts:** Overview stat cards filter by status in one click, tag chips filter by tag in one click, and the **Clear filters** link appears only when at least one filter is active.
- **Out-of-Range Pagination Recovery:** Deleting the last task on a later page (e.g. `?page=2`) automatically redirects to the last valid page instead of showing an empty list.
- **Submission & Feedback Polish:** Forms disable submit buttons while requests are in flight (restored automatically on browser Back navigation via `pageshow`), realtime searches dim the results container while fetching, both password fields on Sign Up include visibility toggles, and non-Undo success banners auto-dismiss after 5 seconds while **Undo** and error banners stay visible.

### Assumptions

- **Personal Task Ownership:** Tasks belong to individual authenticated users (`user_id` foreign key); team sharing, assignees, and role hierarchies are out of scope.
- **Single Optional Tag per Task:** Each task supports one optional tag string (up to 50 characters) with autocomplete suggestions rather than a many-to-many tag pivot table.
- **Password Reset Not implemented:** Email-based password reset is not implemented.
- **Immediate Undo Only:** Soft-deleted tasks can be restored immediately via the **Undo** flash banner; a separate Trash/Archive management page is not included.

---

## Testing & Code Quality

The test suite uses **Pest** with an in-memory SQLite database configured in `phpunit.xml`.

```bash
# Run the full test suite
php artisan test --compact

# Format PHP files with Laravel Pint
php vendor/bin/pint --format agent
```

---

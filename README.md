# ProManager — Laravel 12 Project Management System

A full-featured, white-themed, mobile-responsive project management application built with **Laravel 12** and **MySQL**. Manage projects, tasks, subtasks, time tracking, calls, meetings, documents, and budget — all in one clean interface.

---

## ✨ Features

| Module | Capabilities |
|---|---|
| **Projects** | Create/edit/delete projects, set status, priority, color, budget, progress tracking, team members |
| **Tasks** | Kanban board (To Do / In Progress / Review / Done), priority levels, assignees, due dates, estimated hours |
| **Subtasks** | Nested subtasks per task, toggle completion, auto-update task progress |
| **Time Tracking** | Log time entries with start/end times, billable flag, hourly rate, per-task association |
| **Meetings** | Schedule online/in-person/hybrid meetings, attendees, meeting links, notes, action items |
| **Project Calls** | Log internal/client/vendor calls with duration, status, notes, recording URLs |
| **Documents** | Upload files (up to 50MB), categorize (contract/invoice/report/design), download |
| **Budget** | Expense/income tracking, vendor management, invoice numbers, budget vs actual comparison |
| **Dashboard** | Overview stats, recent projects, my tasks, upcoming meetings |
| **Authentication** | Login, Register, Logout (session-based auth) |

---

## 🎨 Design

- **White/light color theme** — clean, professional, minimal
- **Mobile responsive** — sidebar collapses with hamburger menu on mobile
- **Consistent UI system** — cards, badges, modals, progress bars, stats
- **No heavy CSS framework** — pure custom CSS with CSS variables
- **Alpine.js** for interactive components (task board, modals)
- **Font Awesome** icons throughout

---

## 🛠 Tech Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Database**: MySQL 8.0+ (or MariaDB 10.3+)
- **Frontend**: Blade templates, Alpine.js, Pure CSS
- **Auth**: Laravel built-in session authentication
- **Storage**: Laravel public disk for document uploads

---

## 🚀 Installation & Setup

### 1. Prerequisites

Make sure you have installed:
- PHP 8.2+
- Composer
- MySQL 8.0+ or MariaDB
- Node.js (optional, no asset build required)

### 2. Clone / Copy the Project

```bash
# If cloning from git
git clone <your-repo-url> project-manager
cd project-manager

# Or navigate to the project folder
cd project-manager
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Now edit `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Create the MySQL Database

```sql
CREATE DATABASE project_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or via command line:
```bash
mysql -u root -p -e "CREATE DATABASE project_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 6. Run Migrations

```bash
php artisan migrate
```

This creates these tables:
- `users`
- `projects` + `project_user` (pivot)
- `tasks` + `subtasks`
- `time_entries`
- `meetings` + `meeting_user` (pivot)
- `project_calls` + `call_user` (pivot)
- `documents`
- `budget_items`

### 7. Seed Demo Data (Optional but recommended)

```bash
php artisan db:seed
```

This creates:

| User | Email | Password | Role |
|---|---|---|---|
| Admin User | admin@example.com | password | admin |
| Jane Smith | jane@example.com | password | manager |
| John Developer | john@example.com | password | member |
| Alice Designer | alice@example.com | password | member |

Plus 3 sample projects with tasks, time entries, meetings, calls, and budget items.

### 8. Set Up Storage Link

```bash
php artisan storage:link
```

This is required for document uploads to be publicly accessible.

### 9. Start the Development Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

Login with: `admin@example.com` / `password`

---

## 📁 Project Structure

```
project-manager/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   └── AuthController.php          # Login, Register, Logout
│   │       ├── DashboardController.php          # Dashboard overview
│   │       ├── ProjectController.php            # CRUD for projects
│   │       ├── TaskController.php               # Tasks + Subtasks CRUD
│   │       ├── TimeEntryController.php          # Time tracking
│   │       ├── MeetingController.php            # Meetings management
│   │       ├── ProjectCallController.php        # Calls management
│   │       ├── DocumentController.php           # File uploads/downloads
│   │       └── BudgetController.php             # Budget items
│   └── Models/
│       ├── User.php
│       ├── Project.php
│       ├── Task.php
│       ├── Subtask.php
│       ├── TimeEntry.php
│       ├── Meeting.php
│       ├── ProjectCall.php
│       ├── Document.php
│       └── BudgetItem.php
├── database/
│   ├── migrations/              # 6 migration files
│   └── seeders/
│       └── DatabaseSeeder.php   # Demo data
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php    # Main layout with sidebar + header
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── dashboard/
│       │   └── index.blade.php
│       ├── projects/
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       ├── tasks/
│       │   └── index.blade.php  # Kanban board with modals
│       ├── time-tracking/
│       │   └── index.blade.php
│       ├── meetings/
│       │   └── index.blade.php
│       ├── calls/
│       │   └── index.blade.php
│       ├── documents/
│       │   └── index.blade.php
│       └── budget/
│           └── index.blade.php
└── routes/
    ├── web.php                  # Main routes
    └── auth.php                 # Auth routes
```

---

## 🗺 Routes Overview

```
GET    /                          → Redirect to dashboard
GET    /login                     → Login page
POST   /login                     → Authenticate
GET    /register                  → Register page
POST   /register                  → Create account
POST   /logout                    → Log out

GET    /dashboard                 → Dashboard

GET    /projects                  → All projects
POST   /projects                  → Create project
GET    /projects/create           → Create form
GET    /projects/{id}             → Project overview
GET    /projects/{id}/edit        → Edit form
PUT    /projects/{id}             → Update project
DELETE /projects/{id}             → Delete project

GET    /projects/{id}/tasks           → Task kanban board
POST   /projects/{id}/tasks           → Create task
PUT    /projects/{id}/tasks/{tid}     → Update task
DELETE /projects/{id}/tasks/{tid}     → Delete task
POST   /projects/{id}/tasks/{tid}/subtasks          → Create subtask
PUT    /projects/{id}/tasks/{tid}/subtasks/{sid}    → Update subtask
DELETE /projects/{id}/tasks/{tid}/subtasks/{sid}    → Delete subtask

GET    /projects/{id}/time-tracking   → Time tracking list
POST   /projects/{id}/time-tracking   → Log time
PUT    /projects/{id}/time-tracking/{eid}  → Update entry
DELETE /projects/{id}/time-tracking/{eid}  → Delete entry

GET    /projects/{id}/meetings        → Meetings list
POST   /projects/{id}/meetings        → Create meeting
PUT    /projects/{id}/meetings/{mid}  → Update meeting
DELETE /projects/{id}/meetings/{mid}  → Delete meeting

GET    /projects/{id}/calls           → Calls list
POST   /projects/{id}/calls           → Log call
PUT    /projects/{id}/calls/{cid}     → Update call
DELETE /projects/{id}/calls/{cid}     → Delete call

GET    /projects/{id}/documents        → Documents list
POST   /projects/{id}/documents        → Upload document
GET    /projects/{id}/documents/{did}/download  → Download file
DELETE /projects/{id}/documents/{did}  → Delete document

GET    /projects/{id}/budget           → Budget overview
POST   /projects/{id}/budget           → Add budget item
PUT    /projects/{id}/budget/{bid}     → Update item
DELETE /projects/{id}/budget/{bid}     → Delete item
```

---

## 🖥 Screenshots Overview

| Page | Description |
|---|---|
| **Dashboard** | Stats cards, recent projects grid, my tasks list, upcoming meetings |
| **Projects Index** | Card grid with color bars, progress bars, status badges |
| **Project Overview** | Header with progress, stats, mini task board preview |
| **Task Board** | 4-column kanban, click task to open side panel with subtasks |
| **Time Tracking** | Stats + sortable table with log time modal |
| **Meetings** | Card grid with join links, attendee avatars, mark done action |
| **Calls** | Table view with type/status filters and log call modal |
| **Documents** | Category filters, file grid with download, upload modal |
| **Budget** | Budget vs actual chart overview, itemized expense table |

---

## ⚙️ Configuration Notes

### File Upload Size
Edit `php.ini` to allow larger uploads:
```ini
upload_max_filesize = 50M
post_max_size = 50M
```

Or configure in `config/filesystems.php` for storage options.

### Email (for notifications, optional)
Configure `.env` with SMTP settings:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

### Production Deployment
```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🔒 Security

- CSRF protection on all forms
- Auth middleware on all protected routes
- Input validation on all controller methods
- Soft deletes for projects, tasks, and documents
- Password hashing via Laravel's built-in bcrypt

---

## 📦 Dependencies

| Package | Version | Purpose |
|---|---|---|
| laravel/framework | ^12.0 | Core framework |
| laravel/sanctum | ^4.0 | API token auth (future API support) |
| Alpine.js (CDN) | 3.13.0 | Reactive UI components |
| Font Awesome (CDN) | 6.5.0 | Icons |
| Google Fonts | - | Inter typeface |

---

## 🤝 Extending the System

### Add Team Member Permissions
Add role-based checks in controllers:
```php
if (auth()->user()->role !== 'admin') {
    abort(403);
}
```

### Add Email Notifications
Use Laravel's notification system:
```bash
php artisan make:notification TaskAssigned
```

### Add API Endpoints
Laravel Sanctum is already included. Add API routes in `routes/api.php`.

---

## 📄 License

MIT License. Free to use and modify for personal and commercial projects.

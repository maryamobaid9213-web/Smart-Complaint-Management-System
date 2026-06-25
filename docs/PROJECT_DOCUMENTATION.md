# Complaint Hub — Full Project Documentation

## Overview

Complaint Hub is a Laravel-based campus complaint management system. It centralizes student complaints, supports staff assignment and status updates, and gives administrators oversight through dashboards, reports, and user management.

The application is built with:
- Laravel PHP framework
- MySQL/MariaDB database
- Bootstrap / Tailwind CSS and custom CSS
- JavaScript for UI interactions and theme persistence

---

## Key Features

- Student complaint submission and tracking
- Role-based dashboards for students, staff, and admins
- Complaint assignment and workflow updates
- Notification system for complaint activity
- Email templates for new complaints, assignment, and status updates
- Public landing page with guest tracking modals
- Profile, theme, and notification preferences
- Valid student registration enforcement during signup
- Admin reports and complaint filters

---

## User Roles

### Student

- Registers using a valid registration number
- Submits new complaints with title, description, category, priority, and attachments
- Views personal complaint dashboard and status summaries
- Reads notifications and complaint updates
- Edits profile and preferences

### Staff

- Views assigned complaints and staff dashboard metrics
- Updates complaint status and resolution details
- Uses staff-only complaint management interfaces
- Receives assignment notifications

### Admin

- Manages complaints, staff, registration codes, and reports
- Assigns complaints to staff and updates status
- Maintains admin settings and user preference defaults
- Oversees the overall complaint lifecycle

---

## System Workflow

### Complaint lifecycle

1. Student submits a complaint via the complaint creation form.
2. The complaint is persisted in `complaints` with a ticket number and initial status.
3. Admin reviews and assigns the complaint to a staff member.
4. Staff updates status as work progresses: pending, in_progress, resolved, or closed.
5. Students receive status updates through in-app notifications and email.
6. Admin and staff can review reports and complaints by status and category.

### Status handling

The live system uses canonical status values:
- `pending`
- `in_progress`
- `resolved`
- `closed`

Legacy values are still supported internally for compatibility:
- `waiting`
- `completed`
- `done`
- `in progress`

---

## Installation

### Prerequisites

- PHP 8.x
- Composer
- Node.js + npm
- MySQL or MariaDB

### Setup steps

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd CMS-main
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Copy environment file and generate an application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. Configure database values in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fixit
   DB_USERNAME=root
   DB_PASSWORD=yourpassword
   ```

6. Run database migrations:
   ```bash
   php artisan migrate
   ```

7. Link storage for file uploads:
   ```bash
   php artisan storage:link
   ```

8. Serve the application locally:
   ```bash
   php artisan serve
   ```

9. Visit `http://127.0.0.1:8000` and register as a student or log in using seeded users.

---

## Code Structure

### Important folders

- `app/Http/Controllers/` — request handlers and web/API controller logic
- `app/Models/` — Eloquent models for users, complaints, notifications, and related entities
- `app/Services/` — business logic services, including complaint workflows
- `app/Mail/` — Mailable classes used for email notifications
- `resources/views/` — Blade templates for guest, student, staff, admin, and email UIs
- `routes/` — route definitions for `web.php` and `api.php`
- `public/` — static assets such as CSS, JS, and images
- `database/migrations/` — database schema definitions
- `database/seeders/` — sample data and seeding logic
- `config/` — Laravel configuration files

### Notable code files

- `routes/web.php` — main web routes and middleware groups
- `routes/api.php` — API routes and sanctum-protected endpoints
- `app/Http/Controllers/ComplaintController.php` — complaint lifecycle and dashboard operations
- `app/Http/Controllers/StaffController.php` — staff complaint pages and updates
- `app/Http/Controllers/AdminController.php` — admin management and reports
- `app/Models/Complaint.php` — complaint model status normalization and helper scopes
- `app/Models/User.php` — user authentication and role checks
- `resources/views/layouts/app-sidebar.blade.php` — authenticated layout with theme support
- `public/js/complaint-hub-theme.js` — theme persistence and compatibility logic
- `resources/views/emails/` — email templates for complaint lifecycle notifications

---

## Routes Overview

### Public routes

- `/` — guest landing page or student home when logged in
- `/login` — login page
- `/register` — student registration page
- `/track` — public ticket tracking interface
- `/help` — help page

### Authenticated routes

- `/complaints` — complaint list and creation flows
- `/profile` — update profile and avatar
- `/settings` — user preference and notification settings
- `/notifications` — open/read notifications
- `/theme` — theme preference save endpoint

### Staff routes

- `/staff/dashboard` — staff dashboard summary
- `/staff/complaints` — assigned complaints and status update forms

### Admin routes

- `/admin/dashboard` — admin control panel
- `/admin/complaints` — complaint management and assignment workflows
- `/admin/reports` — reports and analytics
- `/admin/registrations` — valid registration code management
- `/admin/staff` — staff user administration

---

## Data Model Summary

### `users`

- Primary authentication table
- Fields: `name`, `email`, `password`, `user_type`, `department`, `position`, `phone`, `theme_mode`, `email_notifications`, `system_notifications`

### `students`

- Student profile details linked by email
- Fields: `course`, `year_level`, `department`, `picture`, `bio`

### `complaints`

- Core complaint records
- Fields: `title`, `description`, `category`, `priority`, `status`, `assigned_to`, `resolved_at`, `resolution`, `photo`, `internal_notes`

### `notifications`

- Notification entries for in-app alerts and user actions
- Fields: `user_id`, `type`, `data`, `read_at`

### `valid_registrations`

- Signup whitelist with `registration_number` and `is_used`

---

## UI and Theme Notes

- The authenticated layout uses `resources/views/layouts/app-sidebar.blade.php`.
- Theme mode is persisted in localStorage under `complaint-hub-theme` with legacy support for older keys.
- The landing page uses modal-based login/register flows driven by `public/js/landing-modals.js`.
- Status labels are displayed consistently as `Pending`, `In progress`, `Resolved`, and `Closed`.

---

## Documentation Tools

The repository already includes a helper script to build a Word document from Markdown:

- `scripts/build_documentation_docx.py`
- `scripts/build_documentation_docx.php`

To generate `DOCUMENTATION.docx` from `DOCUMENTATION.md`:

```bash
pip install python-docx
python scripts/build_documentation_docx.py
```

---

## Development Notes

- For database changes, add migrations in `database/migrations/` and run `php artisan migrate`.
- For new UI pages, add Blade files under `resources/views/` and register new routes in `routes/web.php`.
- For email templates, use `resources/views/emails/` and corresponding `App\Mail` classes.
- Keep status normalization centralized in `app/Models/Complaint.php` to support legacy values.

---

## Contact and Support

For local development questions, use the repository issue tracker or review the existing `README.md` and `docs/PROJECT_DOCUMENTATION.md` for current installation and setup guidance.

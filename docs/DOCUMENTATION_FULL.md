# Complaint Hub — Complete Technical Documentation

Generated: May 25, 2026

This document is a consolidated, end-to-end technical handover for the Complaint Hub (Complaint Management Portal) repository in this workspace. It covers architecture, folder layout, frontend and backend components, API reference, database schema, notification system, deployment, testing, change-log, and recommendations.

---

**Contents**

1. Project Overview
2. Complete Project Architecture
3. Full Directory / Folder Structure
4. Frontend Documentation
5. Backend Documentation
6. Complete API Documentation
7. Database Documentation
8. Authentication & Security
9. Notification System
10. Admin Dashboard Documentation
11. User Application Flow
12. Data Flow Documentation
13. Deployment Documentation
14. Change Log
15. Issues & Known Bugs
16. Testing Documentation
17. Final Technical Summary

---

**1. Project Overview**

- Project name: Complaint Hub (Complaint Management Portal)
- Purpose: Centralize campus complaint submission, processing, and reporting. Enable students to submit and track complaints; enable staff to act on assigned complaints; enable admins to manage workflow and generate reports.
- Problem statement: Lack of centralized visibility and streamlined complaint lifecycle management for campus complaints.
- Main objectives:
  - Provide reliable complaint submission and tracking for students.
  - Provide staff with an assignment and status update workflow.
  - Provide administrators with oversight, reporting, and user management.
  - Deliver notification channels (email and in-app) for important events.
- Key features:
  - Complaint submission with attachments and categorization.
  - Role-based dashboards (student, staff, admin).
  - Assignment and resolution workflow with status normalization.
  - Email notifications for key events and a custom in-app notification table.
  - Reports and CSV/Excel/DOCX exports (pdf generation with dompdf present in composer.json).
- User roles supported:
  - Student
  - Staff
  - Admin


**2. Complete Project Architecture**

High-level architecture:
- Web application built on Laravel (app/ directory).
- Blade templates in resources/views for server-rendered frontend.
- Javascript assets in public/js and node-managed dependencies in package.json.
- MySQL/MariaDB (or compatible) as persistence layer (migrations present under database/migrations).
- Mail system via Laravel `Mail` and `Mailable` classes (app/Mail).
- Services and business logic in app/Services and app/Contracts.

Frontend architecture:
- Server-rendered Blade pages for major UI. Key view files under resources/views (student, staff, admin folders).
- Small JS modules for theme/interaction (public/js). CSS via compiled assets (webpack.mix.js present).
- No SPA; page navigation via Laravel routes in routes/web.php.

Backend architecture:
- Controllers under app/Http/Controllers handle request/response and call services.
- Business logic primarily in app/Services with a `ComplaintService` implementing `ComplaintServiceInterface`.
- Models under app/Models use Eloquent (User, Complaint, Notification, Student, Admin, etc.).
- Mailables under app/Mail.
- Custom notification flow uses a bespoke `notifications` table and `App.Models.Notification` model.

Database architecture:
- Migrations in database/migrations contain schema.
- Primary tables of interest: `users`, `students`, `complaints`, `notifications`, `valid_registrations`, plus any audit or pivot tables.

Third-party integrations:
- `barryvdh/laravel-dompdf` for PDF export.
- `guzzlehttp/guzzle` (HTTP client) available for integrations.
- `laravel/sanctum` used for API token auth (routes/api.php uses sanctum middleware).

Services and dependencies:
- PHP >= 7.3 / 8.x compatible
- Composer packages present in composer.json (see root composer.json)
- Node packages installed via `npm install` per package.json


**3. Full Directory / Folder Structure**

(Shortened tree — the repository contains the following top-level entries; this documents each folder and important files)

- artisan — Laravel console entrypoint
- app — Application code (see details below)
  - Console
  - Contracts — e.g. `ComplaintServiceInterface.php`
  - Controllers — `ComplaintController.php`, `StaffController.php`, `AdminController.php`, `NotificationController.php`, `AuthController.php`, plus Api controllers
  - Decorators
  - Exceptions
  - Exports — e.g. `ComplaintsReportExport.php`
  - Http — middleware, Kernel
  - Mail — Mailable classes: `NewComplaintMail`, `StatusUpdateMail`, `AdminComplaintResolutionMail`, `AssignComplaintMail`
  - Models — `User.php`, `Complaint.php`, `Notification.php`, `Student.php`, `Admin.php`, `ValidRegistration.php`
  - Providers — `AppServiceProvider.php` (populates unread counts for sidebar), `AuthServiceProvider.php`, etc.
  - Services — `ComplaintService.php`, `CourierService.php`
- bootstrap — app bootstrap
- config — configuration files
- database
  - factories
  - migrations — contains `create_notifications_table` plus other migrations and a migration for `user_id` & `student_id` additions
  - seeders — `AdminSeeder.php` and others
- docs — `PROJECT_DOCUMENTATION.md` and enhancements
- public — public assets (css, js, images)
- resources
  - js
  - lang
  - views — blade templates (student/, staff/, admin/, emails/)
- routes
  - web.php — main routes and middleware groups
  - api.php — v1 API group with auth and courier endpoints
- scripts — `build_documentation_docx.py` & php helper
- storage — app uploads and framework caches
- tests — PHPUnit configuration and base test classes
- vendor — Composer packages

Explanation of important files:
- `routes/web.php` — defines web routes, role middleware, and pages (login, register, staff/admin dashboards, notification routes). Uses middleware groups `auth`, `staff`, `admin`.
- `routes/api.php` — API endpoints prefixed `/api/v1`, includes notification and courier API endpoints; uses Sanctum for protected endpoints.
- `app/Http/Controllers/ComplaintController.php` — central controller for student complaint lifecycle, admin dashboards, and admin notifications.
- `app/Models/Complaint.php` — complaint model with status normalization helpers and Eloquent relations.
- `app/Models/Notification.php` — application-local notification model (not Laravel's default notification table shape). Holds `message`, `student_id`, `user_id`, `is_read`, and historically added columns.
- `app/Providers/AppServiceProvider.php` — view composer adding unread notification counts to sidebar views.

Core modules breakdown:
- Complaint submission & service: `app/Services/ComplaintService.php` and `app/Contracts/ComplaintServiceInterface.php` handle persistence and business rules.
- Notification module: custom `notifications` table and `Notification` model, plus `NotificationController` for opening and viewing notifications.
- Email module: `app/Mail/*` contains Mailable classes for each notification type.

Shared utilities:
- `app/Helpers` (if present) and `app/Services/CourierService.php` for sending notifications across channels.


**4. Frontend Documentation**

Screens / modules / pages (mapped to Blade views and routes):
- Public landing page: `/` — `welcome` view
- Login/Register: `/login`, `/register` — `AuthController` with `showLoginForm`, `showRegisterForm`
- Dashboard/Student home: `/` served by `ComplaintController::home` and student views in `resources/views/student/`.
- Complaint create: `/complaints/create` — `ComplaintController::create` and `student/complaint_create.blade.php`.
- Complaint detail: `/complaints/{complaint}` — `student/complaint_detail.blade.php`.
- Staff dashboard: `/staff/dashboard` — `StaffController::dashboard` and staff views `resources/views/staff/*`.
- Admin dashboard & management: `/admin/dashboard`, `/admin/manage-complaints` — `ComplaintController::adminDashboard`, admin views in `resources/views/admin/*`.
- Notifications: `/student/notifications`, `/staff/notifications`, `/admin/notifications` — controlled by `ComplaintController` and `StaffController`.

Routing structure:
- See `routes/web.php`. Role-based route groups: `auth` middleware for authenticated users, `staff` middleware for staff, `admin` middleware for admin routes.

State management:
- The app is server-rendered. Per-page state is derived from controller-provided data (Blade variables). Minimal Javascript for small interactions and theme persistence.

Components explanation:
- Layout: `resources/views/layouts/app-sidebar.blade.php` (authenticated shell with sidebar and notification bell).
- Notification bell in sidebar reads unread counts inserted by `AppServiceProvider` view composer.
- Reusable partials for forms and lists under `resources/views/partials`.

Forms and validations:
- Validation is implemented in controllers using `$request->validate(...)` and rules across `ComplaintController`, `StaffController`, `AdminController`.
- File uploads use Laravel storage and `php artisan storage:link` is required for serving uploaded files.

User interactions:
- Create / edit forms for complaints, assignment forms for admin, status update forms for staff.
- Checkbox option `notify_admin` available for staff and admin forms; controls whether an email (and expected in-app notification) is triggered.

Dashboard UI flow:
- Student: shows counts (total, pending, resolved) and a list of personal complaints.
- Staff: shows assigned complaints, quick actions, notification list.
- Admin: shows global metrics, recently created complaints, notifications, and links to manage and report pages.

Notification screens:
- Student notifications: `resources/views/student/notifications.blade.php` (uses `Notification::where('student_id', $studentId)` in `ComplaintController`).
- Staff notifications: `resources/views/staff/notifications.blade.php` (uses `Notification::where('user_id', Auth::id())`).
- Admin notifications: `resources/views/admin/notifications.blade.php` (uses `Notification::whereNull('student_id')->whereNull('user_id')`).

Table structures and UI changes:
- Admin complaint list uses server-side filtering; paging is provided by Eloquent `paginate(10)` in `ComplaintController::getAdminFilteredComplaints`.


**5. Backend Documentation**

Backend architecture recap:
- Request handling via HTTP controllers (app/Http/Controllers).
- Business logic in services (app/Services) to keep controllers thin.
- Eloquent models for persistence and relations.

Modules / controllers / services:
- `ComplaintController` — central operations: create, view, update, delete, admin flows, notification creation.
- `StaffController` — staff-specific dashboard, complaint editing and update.
- `AdminController` — registration and staff management, admin-only tasks.
- `NotificationController` — open notification endpoint and notification resolving.
- `AuthController` & `Auth\ForgotPasswordController` — authentication flows.
- `Api\NotificationController` and `Api\CourierController` — API endpoints for notification settings and courier channels.
- `Services\ComplaintService` — core complaint persistence / normalization.

Middleware:
- `auth` — standard Laravel auth for web routes.
- `staff` and `admin` custom middleware protect role-specific routes (see middleware in `app/Http/Middleware`).

Authentication flow:
- Traditional session-based login via `AuthController`.
- API endpoints use `sanctum` for token-based authentication.

Authorization / roles:
- Role checks implemented on `User` model: `isStudent()`, `isStaff()`, `isAdmin()`.
- Route middleware enforces role restrictions (`staff` and `admin` groups in `routes/web.php`).

Business logic highlights:
- Complaint status normalization in `app/Models/Complaint.php` ensures canonical statuses used across the system.
- Admin assignment logic includes suggested category/priority heuristics (`analyzeComplaint` in `ComplaintController`).
- Notification creation uses the custom `Notification` model.

Error handling and logging:
- Controllers `catch` and `report($e)` when sending mail or performing operations that may fail.
- `Log::error(...)` used in API controllers where errors are returned as 500s with optional debug traces when `app.debug`.


**6. Complete API Documentation**

Notes: The app provides an API under `/api/v1`. The primary documented endpoints in `routes/api.php` include health check, auth, notification settings, and courier integration.

For each endpoint in the project (representative listing):

- API: Health Check
  - URL: `/api/v1/health`
  - Method: GET
  - Auth: none
  - Response success example:
    ```json
    { "status":"OK", "message":"Complaint System API is running", "timestamp": "...", "version":"1.0.0" }
    ```

- API: Auth Login (v1)
  - URL: `/api/v1/auth/login`
  - Method: POST
  - Request headers: `Content-Type: application/json`
  - Body: `email`, `password` (implementation in `AuthController`)
  - Response: token/session info (implementation-specific)
  - Used by: mobile or external clients

- API: Notifications settings
  - URL: `/api/v1/notifications/settings` (GET/PUT)
  - Method: GET, PUT
  - Auth: `sanctum` (must be authenticated)
  - Controller: `App\Http\Controllers\Api\NotificationController::getSettings` and `updateSettings`
  - Request body (PUT): user notification preferences JSON structure. See controller validation rules for schema (many boolean flags and nested arrays).
  - Response: user's notification settings JSON

- API: Courier endpoints
  - Prefix: `/api/v1/courier`
  - Example endpoints: `/channels` (GET), `/send` (POST), `/status/{messageId}` (GET), `/test-connection` (GET)
  - Controller: `App\Http\Controllers\Api\CourierController`

Note: The full controller-level API docs (exact request/response shapes) require inspecting method bodies. The main API is authentication and notification management; core complaint CRUD is primarily web routes and not provided as API resources in this iteration.

Which frontend modules use these APIs:
- Notification settings endpoints are wired to the in-app settings page and client-side settings forms under `resources/views` and the JS that calls `fetch`/AJAX within the UI.

Database tables affected: `users`, `notifications` (for notification endpoints), and possibly `courier_message_logs` (if implemented) for courier endpoints.


**7. Database Documentation**

Database type: MySQL/MariaDB (any SQL supported by Laravel migrations).

ERD explanation (high-level):
- `users` (1) — (1) `admins` or `students` or `staff` profiles via dedicated tables/columns.
- `students` contains student profile linked by email and `student_id` used in `complaints`.
- `complaints` references `student_id` and `assigned_to` (user id string referencing `users.id` for staff).
- `notifications` stores messages for either `student_id` scoped, `user_id` scoped, or broadcast entries where both are null (for admins/global alerts).

All tables (principal): `users`, `students`, `complaints`, `notifications`, `valid_registrations`, plus migration-created ancillary tables.

Example table doc (complaints):
- Table name: `complaints`
- Purpose: store complaint submissions and lifecycle state
- Columns (representative):
  - `id` (PK, bigint auto-increment)
  - `complaint_id` (string) — public identifier used in UI
  - `ticket_number` (string) — e.g. CMP-001
  - `title` (string)
  - `description` (text)
  - `category` (string)
  - `priority` (enum/string)
  - `status` (string) — canonical statuses: pending, in_progress, resolved, closed
  - `student_id` (string) — student identifier
  - `assigned_to` (string) — user id of staff assigned
  - `created_at`, `updated_at`, `resolved_at` (timestamps)
- Primary key: `id`
- Foreign keys: none strictly enforced for `student_id` (string) in current migrations; `assigned_to` often stored as string to support legacy value shapes
- Indexes: `complaint_id` / `ticket_number` / `student_id` frequently used
- Sample data:
  - { complaint_id: "1", ticket_number: "CMP-001", title: "Broken water tap", status: "pending", student_id: "STU-100" }

Example table doc (notifications):
- Table name: `notifications` (custom table used by this app — not Laravel's default notifications table)
- Purpose: store in-app messages for students/staff/admins
- Columns (representative from migrations in repo):
  - `id` (PK)
  - `message` (string / text)
  - `student_id` (string, nullable) — when notification targets a student
  - `user_id` (unsignedBigInteger, nullable) — when targeting a staff user
  - `is_read` (boolean) — false for unread
  - `created_at`, `updated_at`
- Primary key: `id`
- Relationships:
  - `user_id` -> `users.id` (optional)
  - `student_id` -> `students.student_id` (logical mapping)

Indexes: the code frequently queries by `student_id` or `user_id` and `is_read`.

For a full ERD diagram, export table schema and use a diagram tool (MySQL Workbench or online ERD generator). Key foreign/relationship mappings are described above.


**8. Authentication & Security**

Login flow:
- Session-based authentication handled by `AuthController`.
- `routes/web.php` contains `/login`, `/register`, and password reset routes.

Signup flow:
- Registration validates registration numbers via `ValidRegistration` or `ValidRegistration` model/table (see `app/Models/ValidRegistration.php`), used to limit signups.

Password reset flow:
- Password reset uses `Auth\ForgotPasswordController` and `AuthController::resetPassword` endpoints; mailed reset links rely on configured mail driver.

Token/session management:
- `sanctum` used for API token routes, with `auth:sanctum` middleware applied in `routes/api.php`.

Roles and permissions:
- Roles stored in `users.user_type` (string values: student, staff, admin) and checked using `User::isStudent()`, `isStaff()`, `isAdmin()` methods in `app/Models/User.php`.
- Route middleware uses role checks to restrict access.

Security checks:
- Controllers use `$request->validate(...)` to validate inputs.
- Sensitive actions check ownership: e.g., staff-only edit checks assigned_to, student-only actions verify `student_id` mapping.
- Email and system notification preferences are respected with `prefersEmailNotifications()` and `prefersSystemNotifications()` in `User`.

API protection:
- `sanctum` tokens with proper middleware for API endpoints.


**9. Notification System**

Architecture:
- The project uses a custom `notifications` table and `App\Models\Notification` model
- Notification rows are created in controllers with `Notification::create([...])` for students, staff, or admin scoped messages.
- The application does not rely on Laravel's `notifications` default structure (which stores `data`, `type`, `notifiable_type`, `notifiable_id`); instead an app-specific shape is used.

Bell notification flow (sidebar):
- `AppServiceProvider::boot()` defines a view composer for `partials.sidebar-nav` and computes unread counts:
  - Admin unread: rows where `student_id` IS NULL and `user_id` IS NULL and `is_read` = false
  - Student unread: rows filtered by `student_id` and `is_read` = false
  - Staff unread: rows filtered by `user_id` and `is_read` = false
- The Blade partial displays counts using variables inserted by view composer.

Email notification flow:
- `app/Mail/*` contains mailables: `NewComplaintMail`, `StatusUpdateMail`, `AdminComplaintResolutionMail`, `AssignComplaintMail`.
- Controllers call `Mail::to($email)->send(new Mailable(...))` inside try/catch blocks and call `report($e)` on failure.

Trigger conditions:
- New complaint: `ComplaintController::store()` creates a notification (`Notification::create([...])`) and calls `notifyAdminsAboutNewComplaint` which emails admins.
- Assignment: Admin assignment `adminComplaintAssign` creates `Notification::create([...])` for assigned staff and calls notifier to email assigned staff.
- Status updates: Both admin and staff flows include logic to create student notifications when `student_id` is present and to email admins/staff when `notify_admin` or similar flags are set.

Database notification storage:
- `Notification::create([...])` writes a row with `message`, `student_id` or `user_id` and `is_read` false.
- `NotificationController::open($id)` enforces role-safe access and marks notifications read via `$notification->update(['is_read' => true])`.

Why notifications may fail:
- Missing `student_id` or `user_id` mapping can lead to wrong target scope.
- The app uses a custom shape; integration with Laravel's Notification façade requires a custom channel or adapters (previous attempts added a custom DB channel — if rolled back, the app still writes rows manually).
- Email successes/failures are independent; code wraps Mail sending in try/catch to avoid failing DB writes.

Admin complaint notification handling (how the code currently behaves):
- When staff resolves a complaint and checks `notify_admin`, controllers email admins (looping through admin users and sending `AdminComplaintResolutionMail`). Historically, the code sent emails but did not always create a `notifications` table row for admins; admin notifications are represented as rows with `student_id` NULL and `user_id` NULL (broadcast / admin messages).
- The admin notifications listing (admin notifications page and sidebar counts) expects such DB rows to appear. To ensure those rows exist, controller code must explicitly create a `Notification::create([...])` row when intended. The application already does this in many flows (assignment creates `user_id` rows, new complaint creates global admin message), but there are a few code paths (e.g., staff-chosen notify_admin) where email was sent but DB rows were not created — that was the root issue reported earlier.

User notification sync flow:
- When a user visits their notifications page, unread messages are marked read by `->update(['is_read' => true])` in `ComplaintController::studentNotifications`, `StaffController::notifications`, and `ComplaintController::adminNotifications`.


**10. Admin Dashboard Documentation**

Admin modules:
- Dashboard: `ComplaintController::adminDashboard` provides counts and lists of recent complaints, notifications, and metrics.
- Manage complaints: `ComplaintController::manage` uses `getAdminFilteredComplaints` to apply filters and returns a paginated listing.
- Assign complaints: `adminComplaintAssign` view to choose staff and set priority and status.
- Reports: `ComplaintController::reports` provides simple aggregated counts.
- Staff management and registration code management available through `AdminController`.

Dashboard cards and panels:
- Counts: total complaints, pending, in progress, resolved, closed.
- Recent complaints list, notifications snippet (latest 5), and unread count shown in sidebar.

Tables and filters:
- Admin complaint list is filterable by `status`, `category`, `priority`, and a full-text `q` search that spans title, ticket, and student fields.

CRUD operations and reports:
- Admin can create/manage staff, registrations; assign and update complaints; export reports via `app/Exports`.

Role permissions:
- Admin-only routes guarded by `admin` middleware.

Complaint management notes:
- `adminComplaintAssign` performs assignment and will notify assigned staff (`Notification::create`) and send email via `AssignComplaintMail`.
- When `notify_admin` or similar flags are used, controllers attempt to email and, in most flows, create DB rows (for students and assigned staff). Where DB rows are missing for admin notifications, add an explicit `Notification::create(['message' => ..., 'student_id' => null, 'user_id' => null])`.


**11. User Application Flow**

User journey (student):
1. Visit landing page `/` or register via `/register`.
2. Login and be redirected to student dashboard (if authenticated), handled by `ComplaintController::home`.
3. Create complaint `/complaints/create` → `ComplaintController::store` → complaint persisted and an admin notification and email sent.
4. Track complaint via `/complaints/{id}` or `/track` public endpoint.
5. Receive in-app notifications for status updates and view them via `/student/notifications`.

Staff flow:
1. Login and view assigned complaints at `/staff/dashboard`.
2. Open complaint and update status using `staff.complaints.update` route. If `notify_admin` is checked, email is sent to admins and (expected) DB notification created for admin panel.
3. Notifications for staff appear on `/staff/notifications`.

Admin flow:
1. Login to `/admin/dashboard` and see site-wide metrics.
2. Assign complaints to staff using `admin.complaint.assign` and update statuses via `admin.complaint.update`.
3. View notifications at `/admin/notifications` or via the sidebar.

API mapping with screens: the notification settings screen calls the API endpoints under `/api/v1/notifications/*`. Assignment, complaint create/edit pages rely on server-rendered POST routes.


**12. Data Flow Documentation**

Request lifecycle (example — status update by staff):
- Frontend form POST -> `routes/web.php` -> `StaffController@updateComplaint`
- Controller validates input and persists `Complaint` model changes -> `complaint->save()`
- Controller creates DB notification rows for student if `student_id` present: `Notification::create([...])`
- If `notify_admin` checked, controller emails admins. To make admin see an in-app notification, the controller should also create a DB notification row for admin scope (`student_id` null, `user_id` null).
- Response: redirect to staff dashboard with success message.

Notification flow:
- Controllers write to `notifications` table using `Notification::create`.
- Admin/Staff/Student counts computed by `AppServiceProvider` and shown in the sidebar.
- Opening a notification routes to `NotificationController::open($id)`, which validates access and marks the record as `is_read = true`.


**13. Deployment Documentation**

Environment variables (representative):
- `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Mail: `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`
- Queue: `QUEUE_CONNECTION` (if set to `database` or `redis` for queued mailables)

Build process:
- Composer dependencies: `composer install`
- Node dependencies & assets: `npm install` then `npm run dev` or `npm run prod` (uses webpack.mix.js)
- Database migrations: `php artisan migrate`

Hosting setup:
- Standard PHP hosting or Laravel-ready VPS/containers. Serve via Apache/Nginx + PHP-FPM and queue workers for queued mails if used.

CI/CD flow:
- Not described in repository; recommended pipeline:
  - Install dependencies, run tests, run migrations on staging, run asset build, deploy.

Production configuration:
- Use strong `APP_KEY`, `APP_DEBUG=false`, configure caching: `php artisan config:cache`, `php artisan route:cache`.
- Configure mail provider (SMTP) and monitor sending.

Server requirements:
- PHP 8.x (composer.json allows 7.3|8.0+), MySQL/MariaDB, Node.js for asset build.


**14. Change Log**

(Representative — derived from recent code and migrations)
- Added custom `notifications` table with `message`, `student_id`, `user_id`, `is_read` columns.
- Added `user_id` and `student_id` migrations to support scoping.
- Complaint lifecycle improvements: status normalization and suggestive assignment logic.
- Email templates and mailables for assignment, status update, and admin resolution.

Recent modifications (as of May 25, 2026): see migrations `2026_04_*` files and the `ENHANCEMENT_NOTIFICATIONS.md` for planned real-time improvements.


**15. Issues & Known Bugs**

- In some flows (staff selecting "Notify Admin about this update") email notifications are sent to admins, but the app's DB notifications were not created in the `notifications` table — this causes the admin panel or bell count to not reflect the update. Root cause: controller emails were sent but an explicit `Notification::create([...])` row for admin scope was missing in that branch. The fix is to create a `notifications` row for admin scope when `notify_admin` is true (and admin prefers in-app notifications). An implementation-safe approach is to use `Notification::create(['message' => ..., 'student_id' => null, 'user_id' => null])` after sending emails or to use Laravel Notifications with a custom database channel adapter that writes the app's expected row shape.
- The repository mixes an app-specific `notifications` table shape with references in docs to Laravel's default notifications. Keep to the app-specific shape unless migrating fully to Laravel's notifications system.

Improvement suggestions:
- Standardize on Laravel's Notification system (either migrate DB schema to Laravel's default or implement a small adapter channel to write to the custom `notifications` table).
- Add unit and feature tests around notification creation paths (staff update → admin email + DB notification).
- Add logging/metrics for mail delivery errors and DB notification creation failures.


**16. Testing Documentation**

Unit tests:
- Tests live under `tests/` and use PHPUnit (composer dev dependencies include phpunit).
- Add tests for `ComplaintService` behaviors and notification creation.

API tests:
- Add tests for `api/v1/notifications` endpoints using Sanctum test tokens.

Manual test cases (representative):
- Student submit complaint: fill create form, assert complaint persisted, admin email sent, admin DB notification created.
- Staff updates status to resolved and checks "Notify Admin": assert admin email sent, and admin notification exists in DB with `is_read=false`.
- Admin opens notification: assert redirect to complaint detail and notification marked read.

Validation checklist:
- All form validation rules are enforced (see `$request->validate` usages).
- File uploads restricted to image types and max 5MB.
- Status enum validation present in update endpoints.


**17. Final Technical Summary**

Complaint Hub is a mature Laravel application that implements a traditional multi-role complaint workflow. The codebase uses server-rendered Blade templates, Eloquent models, and a mixture of in-app and email notification flows. The main technical debt items and risks are:
- Custom notification table shape differing from Laravel default notifications — consider standardizing to prevent integration drift.
- Gaps in some flows where emails are sent but DB notification rows are not created (root cause for the original issue reported). Add explicit notification creation or a custom Notification channel adapter.
- Limited automated tests around notification flows — add unit/feature tests to prevent regressions.

Recommendations:
- Add automated tests around notification creation for staff-to-admin flows.
- Consider implementing a small adapter that uses Laravel Notifications with a custom channel that writes the app's expected `notifications` table rows; this allows using `Notify::send()` and reuses Laravel Notification classes without changing the rest of the app.
- Standardize `notifications` schema, or create a migration and adapter to translate Laravel Notification payloads into the app shape.

---

Appendix: Key files / quick references
- `routes/web.php` — web routes (role-based groups)
- `routes/api.php` — API routes (v1)
- `app/Http/Controllers/ComplaintController.php` — main logic for complaints and admin dashboards
- `app/Models/Complaint.php` — complaint model
- `app/Models/Notification.php` — custom notification model
- `app/Providers/AppServiceProvider.php` — notification counts view composer
- `resources/views/admin/notifications.blade.php` — admin notifications list
- `resources/views/staff/notifications.blade.php` — staff notifications list
- `resources/views/student/notifications.blade.php` — student notifications list

If you want, I can:
- Produce a PDF/Word export of this document using `scripts/build_documentation_docx.py`.
- Generate an ERD diagram in SVG/PNG by introspecting the migration files.
- Create a focused developer guide that explains how to fix the staff->admin notification DB-row gap (I can implement the fix and add tests).

---

End of document.

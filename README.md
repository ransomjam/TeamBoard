# TeamBoard — Internal Announcement & Employee Directory System

**TeamBoard** is a full-stack organisational intranet web application built with **Laravel 13** and **MySQL 8** for the course **CENP6310 – Intranet Systems Development**.

It provides a single, authenticated platform for staff to read and publish internal announcements, search the employee directory by department, and share or download organisational documents securely.

---

## Technology Stack

- **Backend:** PHP 8.5+, Laravel 13 (MVC, Eloquent ORM, Policies, Form Requests, Middleware, Fortify Authentication)
- **Database:** MySQL 8
- **Frontend:** Laravel Blade templates, HTML5, CSS3 (custom design system), plain JavaScript, Vite
- **Testing & Quality:** PHPUnit 12, Laravel Pint

> No SPA JavaScript frameworks (React, Vue, Next.js) or NoSQL databases are used.

---

## Application Features

1. **Authentication & Profile Management**
   - Session-based login, logout, and password reset via Laravel Fortify.
   - Public self-registration is disabled; employee accounts are provisioned by administrators.
   - Inactive accounts are blocked on login and signed out automatically by `EnsureUserIsActive`.
   - Staff can update their contact information, upload a profile photograph, and change their password on **My Profile**.

2. **Dashboard**
   - Live counts from MySQL for active employees, published announcements, shared documents, and departments.
   - Recent announcements, recently uploaded documents, and quick navigation shortcuts.

3. **Internal Announcement & Notice Board**
   - Create, view, edit, and delete announcements with **Category**, **Priority** (`Normal`, `Important`, `Urgent`), **Status** (`Published` / `Draft`), and optional **Expiry Date**.
   - Search by title/body, filter by category and priority, and switch between the **Published Board** and **My Announcements**.
   - Role-based authorisation via `NoticePolicy`: employees manage their own notices; administrators manage all notices.

4. **Employee Directory**
   - Browse all active staff members, search by name, and filter by department.
   - View individual employee profiles with optional photographs, job title, department, email, phone number, date joined, and recent announcements.

5. **Document Management & Sharing**
   - Upload documents (`pdf`, `doc`, `docx`, `xls`, `xlsx`, `ppt`, `pptx`, `txt`, `csv`, `png`, `jpg`, `jpeg`, up to 10 MB) with extension, MIME type, and size validation.
   - Files are saved with generated UUID filenames on the private `local` disk (`storage/app/private/documents`) and streamed through an authorised download route (`GET /documents/{document}/download`).
   - Search by title, filter by category, and enforce ownership/admin permissions for deletion via `DocumentPolicy`.

6. **Administration Panel**
   - Restricted to administrators via the `admin` middleware (`EnsureUserIsAdministrator`).
   - Overview statistics plus full management screens for **Employee Accounts** (register, edit, assign departments/roles, activate/deactivate), **Departments**, **All Announcements**, and **Shared Documents**.

---

## User Roles

| Role | Capabilities |
| :--- | :--- |
| **Administrator** | Full access to `/admin`, registers/edits/activates/deactivates employees, manages departments, and can edit or delete any announcement or document. |
| **Employee** | Accesses the dashboard, publishes and manages their own announcements, searches the employee directory, uploads/downloads shared documents, deletes their own documents, and updates their own profile. |

---

## Installation & Setup

### Prerequisites
- PHP 8.3+ (tested on PHP 8.5.13 with Laravel Herd)
- Composer 2.x
- MySQL 8.0+
- Node.js 20+ and npm
- Git

### 1. Clone and Install Dependencies
```bash
git clone <repository-url> TeamBoard
cd TeamBoard
composer install
npm install
npm run build
```

### 2. Environment Configuration
Copy `.env.example` to `.env` if it does not already exist, then generate the application key and storage symlink:
```bash
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

### 3. MySQL Database Setup
Create the MySQL database and user (if not already created):
```sql
CREATE DATABASE IF NOT EXISTS teamboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'teamboard_user'@'127.0.0.1' IDENTIFIED BY 'your_mysql_password';
GRANT ALL PRIVILEGES ON teamboard.* TO 'teamboard_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Update your `.env` file with your local MySQL credentials and a development seed password:
```dotenv
APP_NAME=TeamBoard
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teamboard
DB_USERNAME=teamboard_user
DB_PASSWORD="your_mysql_password"

# Password applied to seeded development accounts (development only)
DEMO_USER_PASSWORD="TeamBoard@Demo2026"
```

### 4. Run Migrations & Seed Sample Data
```bash
php artisan migrate --seed
```
This creates all 12 tables and populates **7 departments**, **10 staff accounts**, **7 announcements**, and **5 downloadable sample documents** in private storage.

> `DatabaseSeeder` refuses to run when `APP_ENV=production`, and `UserSeeder` reads `DEMO_USER_PASSWORD` from `.env` so no credentials are stored in source control.

### 5. Start the Application
```bash
php artisan serve
```
Visit `http://127.0.0.1:8000` in your browser.

---

## Demonstration Login Credentials

Use the password you set for `DEMO_USER_PASSWORD` in `.env` (for example `TeamBoard@Demo2026` in the local development setup):

| Role | Email | Name | Department |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@teamboard.test` | Grace Mensah | Information Technology |
| **Employee** | `amelia.clarke@teamboard.test` | Amelia Clarke | Human Resources |
| **Employee** | `daniel.okafor@teamboard.test` | Daniel Okafor | Executive Office |
| **Employee** | `samuel.boateng@teamboard.test` | Samuel Boateng | Information Technology |

---

## Project Structure (MVC Overview)

```text
app/
├── Actions/Fortify/        # Profile and password update actions
├── Enums/                  # UserRole, NoticeCategory, NoticePriority, NoticeStatus, DocumentCategory
├── Http/
│   ├── Controllers/        # DashboardController, NoticeController, EmployeeController, DocumentController, ProfileController
│   │   └── Admin/          # AdminDashboardController, EmployeeController, DepartmentController, NoticeController, DocumentController
│   ├── Middleware/         # EnsureUserIsActive, EnsureUserIsAdministrator
│   └── Requests/           # StoreNoticeRequest, UpdateNoticeRequest, StoreDocumentRequest, Admin/*
├── Models/                 # User, Department, Notice, Document
├── Policies/               # NoticePolicy, DocumentPolicy, UserPolicy, DepartmentPolicy
└── Providers/              # AppServiceProvider, FortifyServiceProvider
database/
├── factories/              # Model factories for testing
├── migrations/             # Schema definitions (departments, users fields, notices, documents)
└── seeders/                # DepartmentSeeder, UserSeeder, NoticeSeeder, DocumentSeeder
resources/
├── css/app.css             # Custom navy-and-white CSS3 stylesheet
├── js/app.js               # Sidebar toggle, account dropdown, alert dismiss, delete confirmations
└── views/                  # Blade layouts, components, auth, dashboard, notices, employees, documents, admin
routes/
└── web.php                 # Protected web routes and /admin route group
tests/
└── Feature/                # PHPUnit feature tests for auth, dashboard, notices, directory, documents, admin
```

---

## Verification & Testing

Run the automated test suite and code style formatter:
```bash
php artisan test
./vendor/bin/pint --dirty
```

Check migrations and registered routes:
```bash
php artisan migrate:status
php artisan route:list --except-vendor
```

---

## Contributing

1. Ensure `.env` stays untracked (`.gitignore` excludes `.env`, `storage/app/private/*`, and `public/build`).
2. Create a feature branch from `main` for each change.
3. Follow existing Laravel conventions, Form Request validation, and Policy authorisation.
4. Format PHP changes with `./vendor/bin/pint --dirty`, rebuild assets with `npm run build` after CSS/JS edits, and ensure `php artisan test` passes before committing.

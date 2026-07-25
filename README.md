# Employee Management System (EMS) — PHP

## Folder Structure

```
ems/
├── assets/
│   ├── css/
│   │   ├── style.css          → sidebar+header dashboard/CRUD pages design
│   │   ├── auth.css           → login/signup design
│   │   └── display.css        → fullscreen glass-card "display" pages design (video bg)
│   ├── video/
│   │   ├── bg-departments.mp4 → departments display page background
│   │   └── bg-neon.mp4        → employees/attendance display page background
│   └── employees.php          → employees list (display-style copy, uses style.css include path)
├── config/
│   └── db.php                 → database connection (change host, dbname, user, pass here)
├── includes/
│   ├── auth.php                → session, CSRF, login-check functions (require_admin_login, csrf_token, csrf_verify)
│   ├── auth_wave.php           → SVG wave design for the login page
│   ├── functions.php           → all DB query helpers (employees, departments, designations, attendance stats)
│   ├── header.php              → dashboard topbar
│   └── sidebar.php             → dashboard sidebar menu
├── sql/
│   ├── schema.sql              → employees, departments, designations, attendance tables
│   └── auth_schema.sql         → users, admins tables
├── admin_login.php             → Admin login page
├── login.php                   → User login page
├── register.php                 → User sign-up page
├── logout.php                   → Logout (both user + admin)
├── dashboard.php                → Main admin dashboard (visible only after login)
├── user_home.php                → Simple page shown after user login
├── employees.php                → Employees list (search + department filter, CRUD entry point)
├── employee_form.php            → Add/Edit employee form
├── employee_delete.php          → Delete employee (POST + CSRF)
├── employees_display.php        → Fullscreen glass-card employee showcase (total/active/dept counts)
├── departments.php              → Departments list + add/edit form (color tag)
├── department_delete.php        → Delete department (POST + CSRF; blocks delete if not empty)
├── designations.php             → Designations list + add/edit form (linked to a department)
├── designation_delete.php       → Delete designation (POST + CSRF; blocks delete if not empty)
├── attendance.php                → Today's attendance list + stats (fullscreen display style)
├── attendance_manual.php         → Marks Present/Absent/Leave for an employee (POST + CSRF, no barcode scan yet)
├── seed_admin.php                → Script to create the first admin account (DELETE after use!)
└── reset_admin_password.php      → Script to reset the admin password (DELETE after use!)
```

## Setup Steps

1. Put the `ems` folder inside `C:\xampp\htdocs\ems\` (make sure it's not double-nested).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and create a database named `ems_db`.
4. In the **Import** tab:
   - First import `sql/schema.sql`
   - Then import `sql/auth_schema.sql`
5. Open `http://localhost/ems/seed_admin.php` in your browser — this creates the first admin account:
   - Username: `admin`
   - Password: `Admin@123`
6. **Important:** Delete the `seed_admin.php` file now (for security reasons). If you forget the password later, use `reset_admin_password.php`, then delete that file too.
7. Go to `http://localhost/ems/admin_login.php` and log in with the above username/password.
8. On success, you'll be taken straight to `dashboard.php`.

## User (regular user) flow

- New account: `http://localhost/ems/register.php`
- Login: `http://localhost/ems/login.php`
- After login: `user_home.php`

## Admin CRUD Flow

- **Employees**: `employees.php` (list, search, department filter) → `employee_form.php` (add/edit) → `employee_delete.php` (delete). Showcase view: `employees_display.php`.
- **Departments**: `departments.php` (list + add/edit with color tag) → `department_delete.php` (delete, blocked if department still has employees/designations).
- **Designations**: `designations.php` (list + add/edit, linked to a department) → `designation_delete.php` (delete, blocked if still in use).
- **Attendance**: `attendance.php` (today's list + stats, fullscreen display style) → `attendance_manual.php` handles marking Present/Absent/Leave via POST. This is manual entry only — barcode-scan attendance is not implemented yet.

All add/edit/delete actions go through `includes/auth.php`'s `require_admin_login()` and CSRF checks (`csrf_token()` / `csrf_verify()`) in `includes/functions.php`.

## A ↔ B Connection (already explained in chat)

The first 3 lines of `dashboard.php`:
```php
require_once __DIR__ . '/includes/auth.php';
require_admin_login();
require_once __DIR__ . '/includes/functions.php';
```
This is the connection between the login system (B) and the dashboard (A). If the admin isn't logged in, `dashboard.php` will never open. The same pattern is used in the first 3 lines of every admin page, including `employees.php`, `departments.php`, `designations.php`, and `attendance.php`.

## Pages still to be written (may be linked in sidebar, but page doesn't exist yet)

- payroll.php
- leave_management.php
- performance.php
- reports.php
- settings.php
- Barcode-scan based attendance (attendance is currently marked manually only)

If you need any of these, just ask and I'll build them.


# IPB Classroom — Laravel Project

A minimal, dark-themed classroom management app built with Laravel.

## Requirements

- PHP 8.2+
- Composer
- MySQL / SQLite
- Node.js (optional, for asset building)

---

## Setup (step by step)

### 1. Create a new Laravel project

```bash
composer create-project laravel/laravel classroom
cd classroom
```

### 2. Paste all the files from this project into the matching paths

Copy every file from this zip into your `classroom/` directory, matching the folder structure exactly.

### 3. Configure your `.env`

```env
APP_NAME="IPB Classroom"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=classroom
DB_USERNAME=root
DB_PASSWORD=

# Or use SQLite:
# DB_CONNECTION=sqlite
# (then run: touch database/database.sqlite)
```

### 4. Run migrations and seed

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 5. Start the server

```bash
php artisan serve
```

Visit `http://localhost:8000`

---

## Default accounts (seeded)

| Role    | Email                     | Password   |
|---------|---------------------------|------------|
| Admin   | admin@classroom.test      | password   |
| Teacher | teacher@classroom.test    | password   |
| Student | student@classroom.test    | password   |

---

## Features implemented

| Requirement                                      | Points | Status |
|--------------------------------------------------|--------|--------|
| Roles: Admin, Teacher, Student                   | 3      | ✅     |
| Responsive design                                | 2      | ✅     |
| Admin can assign roles / edit users              | 2      | ✅     |
| Teacher can create a class                       | 2      | ✅     |
| Teacher can create assignment + attach file      | 2      | ✅     |
| Teacher can grade student submissions            | 2      | ✅     |
| Student can join class with QR or code           | 2      | ✅     |
| Student can upload avatar / profile picture      | 2      | ✅     |
| Student can attach file to assignment            | 2      | ✅     |
| Student can comment on assignment                | 2      | ✅     |
| **Bonus:** Calendar / Dark theme                 | 4      | ✅ Dark |
| **Total**                                        | **25** |        |

---

## File structure

```
app/
  Http/Controllers/
    AuthController.php
    DashboardController.php
    ClassroomController.php
    AssignmentController.php
    AdminController.php
    ProfileController.php
  Models/
    User.php
    Classroom.php
    Assignment.php
    Submission.php
    Comment.php
    ActionHistory.php
  Policies/
    ClassroomPolicy.php
    AssignmentPolicy.php
  Providers/
    AppServiceProvider.php

database/
  migrations/
    *_create_users_table.php
    *_create_classes_table.php
    *_create_assignments_table.php
    *_create_action_history_table.php
  seeders/
    DatabaseSeeder.php

resources/views/
  layouts/
    app.blade.php
    auth.blade.php
  auth/
    login.blade.php
    register.blade.php
  dashboard/
    index.blade.php
  classes/
    show.blade.php
    create.blade.php
    join.blade.php
    qr.blade.php
  assignments/
    show.blade.php
    create.blade.php
  admin/
    dashboard.blade.php
  profile/
    show.blade.php

routes/
  web.php
```

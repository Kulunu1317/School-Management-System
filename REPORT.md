# School Management System (CRUD) - Daily Task Report

## Summary

Implemented full MVC CRUD for Students and Teachers, search by name/email, login with 5-attempt throttle (5-minute lockout), and logout. Added simple UI with forms and list views.

## Functional Requirements Coverage

- **Create Student/Teacher**: forms and controllers implemented.
- **Read/List Students/Teachers**: index pages with pagination.
- **Update Student/Teacher**: edit forms and update actions.
- **Delete Student/Teacher**: delete buttons with confirmation.
- **Search**: name/email search in Student and Teacher list.
- **Login / Logout**: login screen, session-based auth, logout button.
- **Security**: login throttling (5 attempts → 5-minute lock).

## Technical Notes

- Database schema unchanged for Students/Teachers (id, name, email, date_of_birth / subject).
- Validation for required fields, email format, max length, uniqueness.
- Basic UI using Simple.css CDN.

## Files Added / Updated

### Controllers

- Added: [app/Http/Controllers/AuthController.php](app/Http/Controllers/AuthController.php)
- Updated: [app/Http/Controllers/StudentController.php](app/Http/Controllers/StudentController.php)
- Updated: [app/Http/Controllers/TeacherController.php](app/Http/Controllers/TeacherController.php)

### Routes

- Updated: [routes/web.php](routes/web.php)

### Views

- Added layout: [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php)
- Added login view: [resources/views/auth/login.blade.php](resources/views/auth/login.blade.php)
- Added student views:
    - [resources/views/students/index.blade.php](resources/views/students/index.blade.php)
    - [resources/views/students/create.blade.php](resources/views/students/create.blade.php)
    - [resources/views/students/edit.blade.php](resources/views/students/edit.blade.php)
    - [resources/views/students/show.blade.php](resources/views/students/show.blade.php)
- Added teacher views:
    - [resources/views/teachers/index.blade.php](resources/views/teachers/index.blade.php)
    - [resources/views/teachers/create.blade.php](resources/views/teachers/create.blade.php)
    - [resources/views/teachers/edit.blade.php](resources/views/teachers/edit.blade.php)
    - [resources/views/teachers/show.blade.php](resources/views/teachers/show.blade.php)

## How to Use

1. Run migrations to create tables (students, teachers, users).
2. Create a user in `users` table (for login).
3. Visit `/login` to sign in.
4. Manage Students and Teachers from the navigation links.

## Validation Rules (Summary)

- Student: name required max 20, email required unique, date_of_birth required date.
- Teacher: name required max 20, email required unique, subject required max 50.

## Login Throttle

- Login attempts are limited to **5** within **5 minutes** per device/IP.
- Implemented via route throttle middleware.

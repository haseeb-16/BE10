# Employee Management System (BE10)

A core PHP + MySQL employee management application for XAMPP. It uses PDO prepared statements, MVC-inspired separation, password hashing, sessions, CSRF protection, server-side validation, role checks, search, filtering, and pagination.

## Requirements
- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.0+ with PDO MySQL enabled
- A web browser

## Installation (Windows / XAMPP)
1. Extract `EmployeeManagement.zip` into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Import `database/employee_management.sql`.
   - The SQL script creates the `employee_management` database and its three tables.
5. Open `app/config/database.php` and verify the settings:
   - host: `127.0.0.1`
   - database: `employee_management`
   - username: `root`
   - password: empty (the XAMPP default; change if yours is different)
6. Visit `http://localhost/EmployeeManagement/public/`.
7. Register the first account. **The first registered account is automatically assigned the Admin role.** All later registrations receive the Regular User role.
8. Log in and start managing departments and employees.

## Roles
- **Admin:** Can create, edit, and delete employees and departments.
- **Regular user:** Can view/search/filter employees and view departments. They cannot create, edit, or delete records.

## Main features
- Registration, login, logout, session authentication
- `password_hash()` and `password_verify()`
- Employee CRUD and department CRUD
- Employee-to-department relationship
- Search by employee name/email/position
- Filter by department
- Pagination
- PDO prepared statements
- CSRF tokens for POST forms
- Output escaping to reduce XSS risk
- Server-side validation
- Basic error handling and logging

## Project structure
```text
app/
  config/       Database connection
  controllers/  Request handling
  helpers/      Authentication, CSRF, validation, escaping
  models/       Database operations
  views/        Reusable page layout
database/       SQL schema
public/         Web entry point and assets
storage/logs/   Application error log
```

## GitHub
From the project folder:
```bash
git init
git add .
git commit -m "Build employee management system"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/BE10-Employee-Management.git
git push -u origin main
```

## Security notes
- Do not use this demo unchanged for a public production deployment.
- Change database credentials for your environment.
- Keep `storage/` and application source files outside the public web root in a production deployment.
- The first-account-admin approach is intended for a local learning project. Disable public registration or implement an invitation process before deployment.

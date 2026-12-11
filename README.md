# Hospital Management System

A PHP + MySQL educational project for XAMPP.

## Features
- Admin, Doctor, and Patient roles
- Patient registration and login
- Admin creates doctor accounts and manages appointment status
- Patients request appointments and view status/doctor notes
- Doctors review appointments, update status, and add consultation notes
- PDO prepared statements, password hashing, CSRF tokens, and role checks

## Setup (XAMPP on Windows)
1. Extract this folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin` and import `database/hospital_management.sql`.
4. Check `config/database.php` (default XAMPP settings: root with empty password).
5. Visit `http://localhost/hospital-management-system/setup_admin.php` once.
6. Initial admin: `admin@hospital.local` / `Admin@12345`.
7. **Delete `setup_admin.php` immediately after creating the admin.**
8. Open `http://localhost/hospital-management-system/` and sign in.

Admin can create doctor accounts. Patients can register themselves.

## GitHub
Do not upload real patient data, passwords, database backups containing personal data, or production credentials. This is a learning/demo app, not suitable for real hospital use without professional security, privacy, backup, audit, and deployment work.

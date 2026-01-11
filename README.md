# Tuition Center Management System

This is a simple **PHP & MySQL based Tuition Center Management System** project.
It is designed for managing students, teachers, attendance, and fees in a tuition/coaching center.

---

## Features

### Admin Panel

* Admin login
* Add / view teachers
* Add / view students
* Mark and view attendance
* Add and view fees records
* Secure logout

### Teacher Panel

* Teacher login
* Mark student attendance
* Logout

---

## Technologies Used

* PHP (Core PHP)
* MySQL
* HTML, CSS
* Bootstrap
* XAMPP (Apache & MySQL)

---

## Project Setup

### 1. Clone or Download Project

Place the project inside:

```
xampp/htdocs/tuition_center
```

### 2. Database Setup

1. Open phpMyAdmin
2. Create a database named:

```
tuition_center
```

3. Import SQL file:

```
database/tuition_center.sql
```

### 3. Database Configuration

Update database details in:

```
config/db.php
```

---

## Default Login Credentials

### Admin Login

* Username: `admin`
* Password: `admin123`

### Teacher Login

* Username: `sarim`
* Password: `teacher123`

---

## Project Structure

```
tuition_center/
│
├── admin/
├── teacher/
├── config/
├── database/
│   └── tuition_center.sql
├── index.php
└── README.md
```

---

## Security

* Password hashing using `password_hash()`
* Login verification using `password_verify()`
* Session-based authentication
* SQL Injection protection using prepared statements

---

## Use Case

This project is suitable for:

* College / University project
* PHP & MySQL practice
* Tuition or coaching center management

---

## Sarim ghori

Developed as a learning project using PHP and MySQL.

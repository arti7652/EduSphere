# EduSphere — School Management System

A responsive school administration application built with PHP, MySQL, HTML, CSS, JavaScript, and jQuery. EduSphere provides a focused dashboard for managing students, users, teachers, classes, attendance, and fee payments.

## Technology stack

| Layer | Technology |
|---|---|
| Backend | PHP 8+, PDO |
| Database | MySQL 8 / MariaDB |
| Frontend | HTML5, CSS3, JavaScript |
| Library | jQuery 3.7 |
| Local server | XAMPP |

## Features

- Secure admin login with password hashing and CSRF protection
- Dashboard with enrollment, staff, class, attendance, and fee summaries
- Student search, add, edit, and delete workflows
- Teacher directory and class overview
- Daily attendance entry with update support
- Fee payment ledger and payment entry
- Responsive desktop, tablet, and mobile interface
- PDO prepared statements and normalized MySQL schema
- One-time demo-password upgrade to PHP's secure password hashing

## Separate CRUD files

The project now includes clearly separated CRUD modules:

- `students/list.php`, `students/add.php`, `students/edit.php`, `students/delete.php`
- `users/list.php`, `users/add.php`, `users/edit.php`, `users/delete.php`
- Shared login protection and reusable layout are in the `includes` folder.

After login, open `/students/list.php` or `/users/list.php` to use these modules.

## Project structure

```text
EduSphere/
├── assets/             # Responsive CSS and jQuery interactions
├── includes/           # Authentication and shared module layout
├── students/           # Student list, add, edit, and delete pages
├── users/              # User list, add, edit, and delete pages
├── config.php          # PDO database configuration
├── database.sql        # Tables and realistic demonstration data
├── index.php           # Login, dashboard, attendance, and fees
└── README.md
```

## Run with XAMPP

1. Install and open XAMPP, then start **Apache** and **MySQL**.
2. Clone the repository into the XAMPP web directory:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/arti7652/EduSphere.git
   ```

3. Open `http://localhost/phpmyadmin`, choose **Import**, and select `database.sql`.
4. Visit `http://localhost/EduSphere/`.
5. Sign in with `admin@edusphere.test` and `admin123`.

If your MySQL username or password differs, edit the values in `config.php`.

## Security highlights

- PDO prepared statements protect database queries from SQL injection.
- CSRF tokens protect all data-changing forms.
- Output escaping reduces cross-site scripting risk.
- Passwords are stored using PHP's `password_hash()` API.
- Protected modules require an authenticated session.

## Demo credentials

```text
Email:    admin@edusphere.test
Password: admin123
```

Change the demonstration credentials before using the project outside a local development environment.

## Resume description

Developed a responsive School Management System using PHP, MySQL, HTML5, CSS3, JavaScript, and jQuery. Implemented secure authentication, CRUD operations, student and staff management, attendance tracking, fee recording, PDO prepared statements, CSRF protection, search, and responsive dashboard analytics.

## Author

[Arti](https://github.com/arti7652)

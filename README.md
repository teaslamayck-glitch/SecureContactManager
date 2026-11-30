# Secure Contact Manager

## 1. Project Title

**Secure Contact Manager** - SENG 494, Assignment 1.

## 2. Project Description

A small web application for managing a contact list, built with a **custom MVC architecture** (no framework). Visitors can view the contact list, while a single admin user (after logging in) can add, edit and delete contacts. The project applies the required security practices: PDO prepared statements, output escaping with `htmlspecialchars()`, password hashing, server-side validation, and session-based access control.

## 3. Technologies

- **PHP 8** (plain PHP, no framework)
- **MySQL / MariaDB** (via XAMPP)
- **PDO** with prepared statements (no ORM)
- **HTML / CSS** (plain stylesheet, no CSS framework)
- **Git** for version control

## 4. Project Structure

```text
SecureContactManager/
├── index.php                      # Front Controller (single entry point + routing)
├── config/
│   ├── database.example.php       # Example DB settings (safe to commit)
│   └── database.local.php         # Real DB settings (git-ignored)
├── models/
│   ├── Database.php               # Central PDO connection
│   ├── Contact.php                # CRUD queries for contacts
│   └── Admin.php                  # Login verification for the admin
├── controllers/
│   ├── ContactController.php      # List / create / edit / delete
│   └── AuthController.php         # Login / logout
├── views/
│   ├── layouts/main.php           # Shared layout (header + footer)
│   ├── auth/login.php             # Login page
│   ├── contacts/index.php         # Contacts list (public)
│   ├── contacts/create.php        # Add contact form
│   ├── contacts/edit.php          # Edit contact form
│   └── 404.php                    # Not found page
├── assets/css/style.css           # All styles
├── scripts/create_admin.php       # CLI script to create the admin account
├── database.sql                   # Database schema
├── README.md
└── .gitignore
```

## 5. Requirements

- XAMPP (Apache + PHP 8 + MySQL/MariaDB + phpMyAdmin)
- A web browser
- Git (for versioning and submission)
- No additional PHP packages or libraries are required

## 6. Installation Steps

1. **Install XAMPP** from https://www.apachefriends.org and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. **Copy the project folder** into `C:\xampp\htdocs\` so the path becomes `C:\xampp\htdocs\SecureContactManager`.
3. **Create the database**: open http://localhost/phpmyadmin, go to the **Import** tab, choose `database.sql`, and press **Go**. The script creates the `secure_contact_manager` database and both tables.
   - (Alternative: run `C:\xampp\mysql\bin\mysql.exe -u root < database.sql` from the project folder.)
4. **Set up local DB credentials**: the project already includes `config/database.local.php` with the standard XAMPP values (`root`, empty password). Edit it only if your MySQL credentials are different. The file is listed in `.gitignore`, so it is never committed to Git.
5. **Create the admin account**: open a terminal (CMD/PowerShell) inside the project folder and run:
   ```
   C:\xampp\php\php.exe scripts\create_admin.php
   ```
   Choose a username and a password (minimum 8 characters). Only the password hash is stored.
6. **Open the application**: http://localhost/SecureContactManager/index.php?route=contacts

## 7. Security Measures

| Security measure | Where it is used | Why it is used |
|---|---|---|
| PDO Prepared Statements | `models/Database.php`, `models/Contact.php`, `models/Admin.php`, `scripts/create_admin.php` | Prevents SQL Injection by sending user input separately from the SQL query text |
| `htmlspecialchars()` | Every view that prints dynamic data | Prevents Cross-Site Scripting (XSS) by escaping `< > & " '` |
| `password_hash()` | `scripts/create_admin.php` | Passwords are never stored in clear text |
| `password_verify()` | `models/Admin.php` | Safe verification of the password against the stored hash |
| Server-side Validation | `ContactController::validateContact()`, `AuthController::login()` | Input is checked in PHP, so invalid data is rejected even if the browser validation is bypassed |
| Session Protection | `index.php` (HttpOnly + SameSite cookie), `AuthController::login()` (`session_regenerate_id(true)`), `AuthController::logout()` (full session destroy) | Prevents session fixation and protects the session cookie from JavaScript access |
| Access Control | `ContactController::requireLogin()` on create / edit / delete | Write operations are protected on the server, not by hiding buttons |

Additional decisions:

- Deleting uses a **POST form**, never a plain GET link, so a link click or crawler cannot delete data.
- All PHP files (models, controllers, views, config) start with an `APP_RUNNING` check, so they cannot be opened directly in the browser.
- The login error message is always the same generic message, so it does not reveal whether the username exists.
- The real database credentials live only in `config/database.local.php`, which is listed in `.gitignore`.

## 8. How to Run

Application URL: http://localhost/SecureContactManager/index.php?route=contacts

| Route | Method | Access | Purpose |
|---|---|---|---|
| `index.php?route=contacts` | GET | Public | View the contact list |
| `index.php?route=login` | GET / POST | Public | Admin login |
| `index.php?route=logout` | GET | Admin | End the session |
| `index.php?route=contacts/create` | GET / POST | Admin | Add a contact |
| `index.php?route=contacts/edit&id=N` | GET / POST | Admin | Edit contact N |
| `index.php?route=contacts/delete` | POST | Admin | Delete a contact |

Typical flow: open the contacts list, press **Login**, sign in with the admin account, then use **Add Contact**, **Edit** and **Delete**.

## 9. Manual Testing Checklist

Run these checks in the browser before submitting. Each row maps to a security measure from Section 7.

| # | What to test | How | Expected result |
|---|---|---|---|
| 1 | Public list | Open `index.php?route=contacts` without logging in | The list is visible; Add / Edit / Delete controls are not shown |
| 2 | Write protection | Open `index.php?route=contacts/create` while logged out | Redirect to the login page |
| 3 | Login | Log in with the admin account | Redirect to the list; write controls appear; the session cookie is HttpOnly |
| 4 | SQL injection | Save a contact named `x'); DROP TABLE contacts;--` | The text is stored literally; the table is unaffected |
| 5 | XSS | Save a contact named `<script>alert(1)</script>` | The raw text is displayed; no script runs |
| 6 | Validation | Submit an invalid email, a phone with letters, or an empty field | Server-side error messages; nothing is saved |
| 7 | Delete is POST-only | Open `index.php?route=contacts/delete&id=1` in the address bar | Nothing is deleted; deletion only works through the POST form |
| 8 | Generic login error | Try a wrong username, then a wrong password | The same error message in both cases |
| 9 | Direct file access | Open `models/Contact.php` directly in the browser | "Direct access is not allowed." |
| 10 | Unknown route | Open `index.php?route=nothing` | The 404 page is shown |

## 10. AI Tools and References

Used during development (honestly listed as required by the course rules):

- **Z.ai Code (AI coding assistant)** - used for help with structuring the custom MVC project, writing the PHP code, the SQL schema, and this README, and for generating the local test plan.
- **PHP Manual (php.net)** - reference for PDO, `password_hash()`, `password_verify()`, `session_regenerate_id()`, and `htmlspecialchars()`.
- **W3Schools / MDN** - reference for basic HTML and CSS syntax.

All code was reviewed, run, and tested by the student before submission (see Section 9).

## 11. Academic Integrity Statement

I, **[Ahood Naif Alshammar]* * (ID: **[ 202104433]**), confirm that this project is my own individual work for SENG 494 - Assignment 1, submitted on **[ 2026-11-30]**.

I declare that:

- The project was produced as an individual effort as required by the assignment.
- AI tools were used as a development aid as listed in Section 9 (help with code structure and drafting), and I reviewed, understood, and personally verified every part of the submitted code and its behavior through the tests described in the assignment.
- No ready-made framework was used; the MVC structure and routing were written for this project.
- No code was copied from another student, and this project was not shared with others.
- External references were limited to official documentation and the sources listed in Section 9.

Signature: **[Ahood Naif Alshammar]**

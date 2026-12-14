# Campus Complaint and Maintenance Management System
## COMSATS University Islamabad, Sahiwal Campus

Students submit complaints about university facilities (classrooms, labs, furniture,
electricity, internet). The admin views complaints, updates their status, and
generates a summary report.

**Technology:** HTML, CSS, JavaScript (frontend) + PHP (backend) + MySQL (database), run locally on XAMPP.
No external APIs, payment gateways or cloud services are used.

---

## 1. How to run it (XAMPP)

> **Already imported the database?** Do NOT import it again. Only replace the project folder in
> `C:\xampp\htdocs\` with this one. The database, tables and login accounts are unchanged.

1. Copy the whole `complaint-system` folder into `C:\xampp\htdocs\`
2. Open the **XAMPP Control Panel** and click **Start** next to **Apache** and **MySQL**
3. Open `http://localhost/phpmyadmin` → click **Import** → choose
   `database/complaint_system.sql` → click **Go**
4. Open `http://localhost/complaint-system/` in your browser

**Demo accounts**

| Role    | Email              | Password   |
|---------|--------------------|------------|
| Admin   | admin@campus.edu   | admin123   |
| Student | student@campus.edu | student123 |

> If your MySQL root user has a password, put it in `php/config.php` (`$db_password`).

---

## 2. Project limits checklist

| Requirement                        | This project                                              |
|------------------------------------|-----------------------------------------------------------|
| Max 3 main modules                 | 3: Authentication, Complaint Submission, Admin Management |
| Only one database type             | MySQL only                                                |
| Max 2 user roles                   | 2: Student, Admin                                         |
| Max 5 database tables              | 3: `users`, `categories`, `complaints`                    |
| No payment / external API / cloud  | None used, runs on localhost                              |
| At least 3 working functionalities | Register/Login, Submit complaint, View own complaints, View all + filter, Update status, Summary report |
| At least 3 test cases (1 negative) | 6 test cases below (3 negative)                           |

---

## 3. Modules

**Module 1: Authentication**
- Student registration (`register.html`)
- Login for both roles (`index.html`), logout
- Each page checks the session and blocks the wrong role

**Module 2: Complaint Submission (Student)**
- Submit a complaint with category, title, location and description (`submit-complaint.html`)
- View own complaints and their status (`my-complaints.html`)

**Module 3: Admin Management (Admin)**
- View all complaints and filter by status (`admin-complaints.html`)
- Update status: Pending → In Progress → Resolved
- Summary report: totals by status and by category, printable (`admin-summary.html`)

---

## 4. Folder structure

```
complaint-system/
│
├── index.html               Login page
├── register.html            Student registration
├── submit-complaint.html    Student: submit a complaint
├── my-complaints.html       Student: list of own complaints
├── admin-complaints.html    Admin: all complaints + update status
├── admin-summary.html       Admin: summary report
│
├── css/
│   └── style.css            One stylesheet for all pages (COMSATS colours)
│
├── images/
│   └── comsats-logo.png     University logo (header, footer, login page)
│
├── js/
│   ├── common.js            Shared functions (login check, logout, messages)
│   ├── login.js
│   ├── register.js
│   ├── submit-complaint.js
│   ├── my-complaints.js
│   ├── admin-complaints.js
│   └── admin-summary.js
│
├── php/
│   ├── config.php           Database connection + helper functions
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   ├── check_session.php
│   ├── get_categories.php
│   ├── submit_complaint.php
│   ├── get_my_complaints.php
│   ├── get_all_complaints.php
│   ├── update_status.php
│   └── get_summary.php
│
└── database/
    └── complaint_system.sql Import this into phpMyAdmin
```

**How a page works:** The HTML page shows the layout → its JS file sends data to a
PHP file with `fetch()` → PHP reads/writes MySQL and returns JSON → JS shows the result.

---

## 5. Database design

**users**: id, full_name, email (unique), password (hashed), role (student/admin), created_at

**categories**: id, name

**complaints**: id, user_id → users.id, category_id → categories.id, title, location,
description, status (Pending / In Progress / Resolved), created_at, updated_at

Relationships: one user has many complaints; one category has many complaints.

---

## 6. Test cases

| ID    | Test case                        | Steps                                                         | Expected result                                  | Type     |
|-------|----------------------------------|---------------------------------------------------------------|--------------------------------------------------|----------|
| TC-01 | Student submits a complaint      | Log in as student → fill all fields → Submit                  | "Your complaint has been submitted." Shows in My Complaints as Pending | Positive |
| TC-02 | Admin updates complaint status   | Log in as admin → choose "Resolved" in a row → Save           | "Complaint #N updated to Resolved", badge turns green | Positive |
| TC-03 | Admin generates summary          | Log in as admin → Summary Report                              | Correct totals by status and by category         | Positive |
| TC-04 | Login with wrong password        | Enter student@campus.edu with password `wrong123`             | "Wrong email or password." User stays on login page | Negative |
| TC-05 | Submit complaint with empty fields | Log in as student → leave Title empty → Submit              | "All fields are required." Nothing saved         | Negative |
| TC-06 | Register with an existing email  | Register again with student@campus.edu                        | "This email is already registered."              | Negative |

---

## 7. Security basics used

- Passwords are stored with `password_hash()` and checked with `password_verify()`
- All SQL queries use **prepared statements** (prevents SQL injection)
- User text is escaped before showing it on the page (prevents HTML/script injection)
- Admin-only PHP files reject students, even if they type the URL directly

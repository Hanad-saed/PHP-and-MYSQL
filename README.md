# Online Voting System for Student Union

---

## Folder Structure

```
voting_system/
├── index.php              ← Login Page
├── register.php           ← Student Registration
├── vote.php               ← Voting Page
├── results.php             ← Public Results
├── logout.php              ← Logout
├── database.sql            ← MySQL Data
├── includes/
│   └── db.php              ← Database Connection
├── assets/
│   ├── css/style.css       ← Styling
│   └── img/                ← Candidate Photos
└── admin/
    ├── login.php            ← Admin Login
    ├── dashboard.php        ← Admin Dashboard
    ├── candidates.php       ← Candidate Management
    ├── students.php         ← Student Management
    ├── results.php          ← Admin Results
    └── logout.php           ← Admin Logout
```

---

## Installation

### Step 1: Install Software
- **XAMPP** or **WAMP** (Windows)
- **LAMP** (Linux) or **MAMP** (Mac)

### Step 2: Copy the Project
Copy the `voting_system` folder to:
- XAMPP: `C:/xampp/htdocs/voting_system/`
- WAMP:  `C:/wamp/www/voting_system/`

### Step 3: Set Up the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** → name it `voting_system`
3. Click **"Import"** → select `database.sql`
4. Click **"Go"**

### Step 4: Update db.php
Open `includes/db.php` and update:
```php
define('DB_USER', 'root');    // ← Your MySQL username
define('DB_PASS', '');        // ← Your MySQL password
```

### Step 5: Generate the Default Image
Go to: `http://localhost/voting_system/assets/img/generate.php`
(Run this once only, then delete it)

---

## Login Credentials

| Role    | Username/ID   | Password     |
|---------|---------------|--------------|
| Admin   | admin         | password     |
| Student | STU-2025-001  | student123   |

---

## Key Pages

| Page              | URL                                          |
|-------------------|-----------------------------------------------|
| Student Login     | `http://localhost/voting_system/`             |
| Registration      | `http://localhost/voting_system/register.php` |
| Voting            | `http://localhost/voting_system/vote.php`     |
| Results           | `http://localhost/voting_system/results.php`  |
| Admin Panel       | `http://localhost/voting_system/admin/`       |

---

## System Features

### Students:
- Registration with Student ID
- Secure login
- Vote for candidates (one vote per position)
- Confirmation before submitting
- Can vote only once

### Admin:
- Dashboard showing statistics
- Open/close voting automatically
- Add/remove candidates
- View the list of students
- Live results with charts
- Reset a specific student's vote

---

## Security

- Passwords are stored using **bcrypt hashing**
- Protected against SQL Injection with **Prepared Statements**
- Secure session management
- One vote per position — verified on both sides

---

*Built with PHP & MySQL — ICT Class Project 2025*

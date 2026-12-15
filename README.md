# 🩸 BankBlood — Blood Donor Management System

**BankBlood** is a full-stack blood donation and donor discovery web application built with **PHP**, **MySQL**, **Bootstrap 4**, and a modern dark-crimson UI. It connects blood donors with patients in emergency need and provides a dedicated **Admin Panel** to manage registered donors, user queries, and emergency contact details—all backed by one shared MySQL database.

---

## 📌 Quick Overview: How the 2 Panels Work Together

```mermaid
flowchart LR
    DB[(Shared MySQL Database\nblood_donation.sql)]
    U["🩸 Public Portal\n(Root /)\nSearch Donors by Blood Group & City,\nRegister as Donor & Contact Support"]
    A["🛡️ Admin Panel\n(bbadmin/)\nManage Donors, Moderate User Queries,\nUpdate Contact Info & Password"]

    U <--> DB
    A <--> DB
```

| Panel | Location | Who Uses It? | Main Purpose |
| :--- | :--- | :--- | :--- |
| **1. Public Portal** | `/` (root) | Donors & Patients | Register as a blood donor, search available donors by blood group & city, learn blood donation eligibility/facts, and send support queries. |
| **2. Admin Panel** | `bbadmin/` | Blood Bank Admin | View donor & query statistics, search/delete donor records, mark/delete user queries, update helpline contact info, and change admin password. |

---

## ✨ Features by Panel

### 1. 🩸 Public Portal (Root `/`)
- **Home Page (`index.php`)**:
  - Hero carousel with quick links to **Become a Donor** and **Find a Donor**.
  - Essential blood donation tips, who needs blood, blood group compatibility overview (`A+`, `A-`, `B+`, `B-`, `AB+`, `AB-`, `O+`, `O-`), and live featured donor cards.
- **Find a Blood Donor (`need_blood.php`)**:
  - Search donors by **Blood Group** (required) and **City** (optional, across 293 Indian cities).
  - Paginated donor cards (12 per page) displaying name, phone, email, age, gender, city, address, and blood group badge.
- **Become a Blood Donor (`donate_blood.php`)**:
  - Donor registration form capturing personal info, blood group, city, and address, plus eligibility requirements sidebar.
- **Why Donate Blood (`why_donate_blood.php`) & About Us (`about_us.php`)**:
  - Benefits of donating blood, eligibility criteria (age 18–65, weight 50kg+, hemoglobin, donation gap), and mission details.
- **Contact Us (`contact_us.php`)**:
  - Send inquiries stored directly in the `contact_query` table and view live emergency address, phone, and email fetched from `contact_info`.

### 2. 🛡️ Admin Panel (`bbadmin/`)
- **Protected Session Auth (`bbadmin/login.php`, `bbadmin/auth.php`)**:
  - Session-based login with automatic **1-hour inactivity timeout** and logout (`bbadmin/logout.php`).
- **Admin Dashboard (`bbadmin/index.php`)**:
  - Displays live counts for **Total Donors** and **User Queries** with quick-action shortcuts.
- **Donor Management (`bbadmin/donor_list.php`, `bbadmin/delete.php`)**:
  - Paginated donor table (10 records per page) with live search by name, mobile number, or email, plus one-click donor deletion.
- **User Queries Management (`bbadmin/query.php`, `bbadmin/delete_query.php`)**:
  - View incoming messages from the Contact page, mark queries as **Read**, or delete resolved queries.
- **Contact Info & Security (`bbadmin/update_contact.php`, `bbadmin/change_password.php`)**:
  - Dynamically update the helpline address, phone, and email displayed on the public site, and change the admin login password.

---

## 🛠️ Tech Stack

- **Backend**: PHP (MySQLi)
- **Database**: MySQL / MariaDB (`sql/if0_39123696_blood_donation.sql`)
- **Frontend**: HTML5, CSS3 (Custom Midnight/Crimson Dark Theme with `Rajdhani` & `Nunito` fonts), Bootstrap 4.5, jQuery, Font Awesome 5

---

## 📁 Project Structure

```text
BankBlood/
├── sql/
│   └── if0_39123696_blood_donation.sql  # Complete MySQL schema & sample data (7 tables)
├── image/                               # Banner, home & blood-info images
├── bbadmin/                             # 🛡️ Admin Panel
│   ├── auth.php                         # Session & 1-hour timeout guard
│   ├── conn.php                         # Reuses root DB connection
│   ├── navbar.php                       # Admin navigation bar
│   ├── login.php & logout.php           # Admin authentication
│   ├── index.php                        # Admin dashboard
│   ├── donor_list.php & delete.php      # Donor search, pagination & deletion
│   ├── query.php & delete_query.php     # Contact query management
│   ├── update_contact.php               # Live public contact info editor
│   └── change_password.php              # Admin password settings
├── conn.php                             # Centralized MySQL connection (loads env.php)
├── env.example.php                      # Template for database credentials
├── .gitignore                           # Excludes env.php & local IDE/OS files
├── head.php & footer.php                # Shared public navbar & footer
├── index.php                            # Home page
├── donate_blood.php & savedata.php      # Donor registration
├── need_blood.php                       # Donor search by blood group & city
├── why_donate_blood.php                 # Eligibility & donation benefits
├── about_us.php                         # Organization mission & story
├── contact_us.php                       # Contact form & helpline details
└── README.md                            # Project documentation
```

---

## 🗄️ Database Schema (`sql/if0_39123696_blood_donation.sql`)

Both the Public Portal and Admin Panel share one MySQL database with **7 tables**:

- `donor_details` — Registered blood donors (name, mobile, email, age, gender, blood group ID, city ID, address)
- `blood` — 8 standard blood groups (`A+`, `A-`, `B+`, `B-`, `AB+`, `AB-`, `O+`, `O-`)
- `city` — Preloaded list of 293 Indian cities
- `contact_query` — Messages submitted through the Contact Us page
- `query_stat` — Query status lookup (`Read`, `Pending`)
- `contact_info` — Public helpline address, email, and phone managed from Admin
- `admin_info` — Admin login credentials

---

## 🚀 How to Run Locally (XAMPP Setup Guide)

### Step 1: Clone the Repository
Place the project inside your XAMPP `htdocs` folder (for example, `C:\xampp\htdocs\BankBlood`):
```bash
git clone https://github.com/ThakurAniketSingh/BankBlood.git
```

### Step 2: Start Apache & MySQL
1. Open the **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.

### Step 3: Import the Database
1. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
2. Create a new database named `blood_donation`.
3. Select the `blood_donation` database -> **Import** -> choose `sql/if0_39123696_blood_donation.sql` -> click **Go**.

### Step 4: Configure Database Credentials (`env.php`)
Copy `env.example.php` to `env.php` in the project root:
```php
return [
    'DB_HOST' => 'localhost',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    'DB_NAME' => 'blood_donation',
];
```
*(If `env.php` is omitted, `conn.php` automatically falls back to `localhost` / `root` / `blood_donation`.)*

### Step 5: Open in Browser
- **Public Portal**: `http://localhost/BankBlood/`
- **Admin Panel**: `http://localhost/BankBlood/bbadmin/`

> **Default Admin Login (from SQL dump):** Username `admin` / Password `1919` — change it immediately from **Admin → Change Password** after logging in.

---

## 📄 License

This project was created by **Aniket Singh** ([@ThakurAniketSingh](https://github.com/ThakurAniketSingh)). Feel free to explore, learn from, and adapt it!


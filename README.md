# CampusHub — College Event Management System (PHP + MySQL)

A web-based College Event Management System built with **PHP**, **MySQL (MySQLi)**, **HTML5**, and **CSS3** (designed for **XAMPP**).

## Features by Role

- **Student**
  - Register and log in (`auth/register.php`, `auth/login.php`)
  - Browse upcoming events and live remaining seat counts (`index.php`)
  - Register for events with duplicate-registration protection (`student/register_event.php`)
  - View registered events (`student/dashboard.php`) and update profile (`student/profile.php`)
- **Organizer**
  - Create, edit, and delete events (`organizer/add_event.php`, `organizer/edit_event.php`, `organizer/delete_event.php`)
  - View events and registrations on the Organizer dashboard (`organizer/dashboard.php`)
- **Admin**
  - View platform statistics for users, events, and registrations (`admin/dashboard.php`)
  - Manage and remove users (`admin/manage_users.php`) and events (`admin/manage_events.php`)

## Folder Structure

```text
campushub/
├── admin/          # Admin dashboard, manage users & events
├── auth/           # Login, register, logout
├── css/            # Global stylesheet (style.css)
├── database/       # MySQL schema (campushub_db.sql) & sample seed (sample_events.sql)
├── includes/       # DB connection (db_connect.php), header & footer
├── organizer/      # Organizer dashboard & event CRUD
├── student/        # Student dashboard, event registration, profile
└── index.php       # Public landing page & upcoming events
```

## Setup & Installation (XAMPP)

1. **Install XAMPP** (Apache + MySQL + PHP).
2. Place this project folder inside `C:\xampp\htdocs\campushub`.
3. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
4. **Create the Database:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`) or MySQL CLI.
   - Import `database/campushub_db.sql` (creates `campushub_db` and tables `users`, `events`, `registrations`).
   - *(Optional)* Register at least one **Organizer** account first, then import `database/sample_events.sql` to seed 8 sample events.
5. **Configure Database Connection:**
   - Check `includes/db_connect.php` (defaults to `localhost`, user `root`, empty password `""`, database `campushub_db`).
6. **Run the App:**
   - Open `http://localhost/campushub/` in your browser.

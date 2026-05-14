# MMO_WEBSITE_PORTFOLIO

Production-style full-stack portfolio website for a Software Engineering student. The project uses PHP, MySQL, JavaScript, AJAX, sessions, and cookies to deliver a modern developer portfolio with a secure admin dashboard and database-driven content.

Live domain target: [muhammetozturk.infinityfreeapp.com](http://muhammetozturk.infinityfreeapp.com) 
**Live Domain Broken For Now
## Project Overview

This portfolio includes:

- A modern dark UI with glassmorphism styling, responsive layouts, and animated interactions
- Separate public pages for Home, About, Skills, Projects, and Contact
- Dynamic projects loaded from a PHP + MySQL backend via Fetch API
- A contact form with client-side validation and AJAX submission to the database
- An admin authentication flow using PHP sessions, cookies, and password hashing
- An admin dashboard for adding, editing, deleting, and uploading project assets

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP 8+
- MySQL / MariaDB
- Fetch API (AJAX)
- PHP Sessions
- Cookies

## Features

- Fixed blur navbar with responsive mobile menu
- Animated hero area with typing effect and canvas particles
- Real profile photo integration from the provided HEIC image, converted to JPEG
- Scroll reveal animations, loading screen, notification toasts, and scroll-to-top button
- Skills cards with glowing progress bars
- Dynamic project filtering system
- Contact form validation with inline error feedback
- Secure admin login with `password_hash()` / `password_verify()`
- Image upload support for project cards
- Dashboard stats for total projects and total messages

## Folder Structure

```text
/
├── about.php
├── contact.php
├── index.php
├── projects.php
├── skills.php
├── README.md
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
├── ajax/
│   ├── contact_submit.php
│   ├── dashboard_data.php
│   ├── get_projects.php
│   ├── project_delete.php
│   ├── project_get.php
│   └── project_save.php
├── assets/
│   ├── css/
│   │   ├── admin.css
│   │   └── style.css
│   ├── images/
│   │   ├── profile-photo.jpg
│   │   ├── profile-placeholder.svg
│   │   └── projects/
│   └── js/
│       ├── admin.js
│       └── main.js
├── database/
│   └── portfolio_db.sql
└── includes/
    ├── config.php
    ├── footer.php
    ├── functions.php
    └── header.php
```

## Installation Steps

1. Place the project inside your local PHP server root, for example `htdocs` in XAMPP or `www` in MAMP.
2. Start Apache and MySQL.
3. Create the database by importing [`database/portfolio_db.sql`](/Users/muhammet/Documents/MMO_WEBSITE_PORTFOLIO/database/portfolio_db.sql).
4. Update database credentials in [`includes/config.php`](/Users/muhammet/Documents/MMO_WEBSITE_PORTFOLIO/includes/config.php) if your MySQL username or password differs from the defaults.
5. Open the project in your browser through your local server URL.

## XAMPP Notes

- The codebase uses standard PHP and MySQL only. No Node.js, Composer, or framework-specific deployment step is required.
- The application auto-detects subfolder installs, so it works both in XAMPP paths like `http://localhost/MMO_WEBSITE_PORTFOLIO/` and on a root-hosted shared domain.
- Project uploads are stored in `assets/images/projects/`, which should remain writable on the hosting environment.
- The uploaded project image directory includes an `.htaccess` rule to block PHP execution inside the upload path.

## InfinityFree Deployment Notes

1. Upload the project contents to your `htdocs` or `public_html` directory in InfinityFree.
2. Create the MySQL database from the InfinityFree control panel.
3. Import [`database/portfolio_db.sql`](/Users/muhammet/Documents/MMO_WEBSITE_PORTFOLIO/database/portfolio_db.sql).
4. Replace the MySQL credentials in [`includes/config.php`](/Users/muhammet/Documents/MMO_WEBSITE_PORTFOLIO/includes/config.php) with the values provided by InfinityFree.
5. Confirm that `assets/images/projects/` is writable so the admin panel can store uploaded images.

## Database Import Steps

1. Open phpMyAdmin or a MySQL client.
2. Import [`database/portfolio_db.sql`](/Users/muhammet/Documents/MMO_WEBSITE_PORTFOLIO/database/portfolio_db.sql).
3. Confirm that the `portfolio_db` database now contains:
   `admins`, `projects`, `contacts`
4. Keep the `admins` table empty if you want the app to auto-create the default admin account on first load.

## Admin Login Info

- URL: `/admin/login.php`
- Username: `admin`
- Password: `Admin@12345`

The application automatically creates this admin user on first run when the `admins` table is empty.

## Screenshots

Add screenshots after launching locally. Recommended captures:

- Home page hero and featured projects
- About and skills pages
- Projects page with active filtering
- Contact page with form success state
- Admin login and dashboard

## Notes

- The original HEIC profile image was converted to `assets/images/profile-photo.jpg` for browser compatibility.
- If the database is not connected yet, the public projects section falls back to sample project data so the UI still renders during setup.
- Uploaded project images are stored inside `assets/images/projects/`.

## Security Details

- Prepared statements are used for database reads and writes
- Passwords are hashed using PHP password hashing APIs
- Admin pages are protected by session checks
- CSRF tokens protect login, contact, and admin write actions
- Login throttling reduces repeated failed admin login attempts
- Contact submissions use a honeypot field and light rate limiting
- A username cookie is stored only for convenience and does not grant access by itself
- Contact and project forms are sanitized and validated
- Upload handling restricts MIME types, file size, and uploaded script execution

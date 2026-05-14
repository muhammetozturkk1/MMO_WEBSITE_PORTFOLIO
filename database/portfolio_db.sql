CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

DROP TABLE IF EXISTS contacts;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(255) NOT NULL,
    github_link VARCHAR(255) DEFAULT NULL,
    demo_link VARCHAR(255) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_projects_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    subject VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contacts_created_at (created_at),
    INDEX idx_contacts_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO projects (title, description, technologies, github_link, demo_link, image, created_at) VALUES
('HealthTrack Database Project', 'A patient-focused records and analytics platform designed to improve data visibility for appointments, treatment plans, and longitudinal healthcare tracking.', 'MySQL, PHP, Bootstrap', 'https://github.com/muhammetozturkk1', '#', 'assets/images/projects/sample-healthtrack.svg', '2026-01-10 10:30:00'),
('Merch Index System (MIX)', 'A relational database system for a multi-brand fashion retailer that manages products, suppliers, stores, employees, and customer purchases through structured relational tables.', 'MySQL, PHP', 'https://github.com/muhammetozturkk1', '#', 'assets/images/projects/sample-mix.svg', '2026-02-16 14:20:00'),
('Arduino Calculator', 'An embedded systems project that combines keypad input, LCD output, and calculation logic to deliver a working calculator on Arduino hardware.', 'C++, Arduino', 'https://github.com/muhammetozturkk1', '#', 'assets/images/projects/sample-arduino.svg', '2026-03-02 11:15:00'),
('OMNeT++ Lab', 'A network simulation study focused on packet flow behavior, topology modeling, and performance observations using OMNeT++ scenarios.', 'OMNeT++, C++', 'https://github.com/muhammetozturkk1', '#', 'assets/images/projects/sample-omnet.svg', '2026-03-24 09:40:00'),
('CTF Cybersecurity Work', 'A collection of capture-the-flag exercises covering enumeration, privilege escalation, web security, and Linux-based offensive security workflows.', 'Kali Linux, Python, Security', 'https://github.com/muhammetozturkk1', '#', 'assets/images/projects/sample-ctf.svg', '2026-04-14 18:05:00'),
('Portfolio Administration Console', 'A lightweight content management workflow for portfolio projects featuring secure login, image uploads, and asynchronous CRUD actions tailored to shared hosting environments.', 'PHP, MySQL, AJAX', 'https://github.com/muhammetozturkk1', 'http://muhammetozturk.infinityfreeapp.com', 'assets/images/projects/sample-healthtrack.svg', '2026-04-30 16:20:00');

INSERT INTO contacts (name, email, subject, message, created_at) VALUES
('Aylin Demir', 'aylin.demir@novasoft.com', 'Summer Internship Interview', 'Hello Muhammet, your portfolio presentation and database-focused projects are relevant to our summer internship program. Are you available for a short technical screening this week?', '2026-04-22 13:30:00'),
('Kerem Yildiz', 'kerem.yildiz@campuslab.org', 'Project Collaboration Request', 'I reviewed your MIX project summary and would like to discuss a student collaboration around inventory reporting and ERP-style schema design.', '2026-04-28 10:15:00'),
('Selin Kaya', 'selin.kaya@secureops.io', 'CTF and Security Interest', 'Your cybersecurity work caught our attention. We are building a student workshop around CTF methodology and wanted to know whether you would be interested in participating.', '2026-05-03 17:05:00'),
('Mert Arslan', 'mert.arslan@dataworks.dev', 'Portfolio Follow-up', 'Thanks for sharing your portfolio. The admin dashboard and PHP/MySQL structure look solid for a student project. Please send over your availability for an introductory meeting.', '2026-05-07 09:50:00');

-- Default admin account is created automatically by PHP on first run
-- if the admins table is empty.
-- Username: admin
-- Password: Admin@12345

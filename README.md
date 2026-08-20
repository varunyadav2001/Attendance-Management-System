<div align="center">

# 📋 Attendance Management System

**A secure, role-based web solution for managing daily staff/student attendance records, streamlining approvals, and generating administrative reports.**

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JS" />
  <img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="License" />
</p>

[Key Features](#-key-features) • [Tech Stack](#-tech-stack) • [Directory Structure](#-directory-structure) • [Installation](#-getting-started) • [Security](#-security-features)

</div>

---

## 📌 Overview

The **Attendance Management System** is a dynamic web application built to eliminate manual, paper-based attendance logging. Engineered with **PHP** and **MySQL**, it provides granular access control between system administrators and regular users, real-time status logging, and a streamlined onboarding setup.

---

## ✨ Key Features

* 🔐 **Role-Based Authentication:** Protected login gateway redirecting users and admins to dedicated portals based on role privileges.
* 📊 **Administrative Control Panel (`admin_dashboard.php`):** Central dashboard to oversee organizational attendance logs, filter records by date, and manage member profiles.
* 👤 **User Portal (`user_dashboard.php`):** Self-service panel allowing individuals to view personal attendance history and verification statuses.
* ⏱️ **Timestamped Attendance (`attendance.php` / `submit_attendance.php`):** Real-time submission system recording timestamps and preventing duplicate daily entries.
* ⚡ **One-Step Setup Wizard (`install.php`):** Automatic initialization script for database schema deployment and table structure creation.
* 🗃️ **Normalized Relational Schema (`sql/`):** Robust database architecture optimized for fast indexing and reporting queries.

---

## 🛠️ Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Engine** | PHP 7.4+ / PHP 8.x |
| **Database Engine** | MySQL / MariaDB |
| **Frontend UI** | HTML5, CSS3, JavaScript |
| **Local Runtime** | Apache (XAMPP / WAMP / LAMP stack) |

---

## 📁 Directory Structure

```text
Attendance-Management-System/
│
├── assets/
│   ├── css/                # Global stylesheets & UI themes
│   ├── js/                 # Client-side validation scripts
│   └── images/             # UI icons & static brand assets
│
├── includes/
│   ├── db_connect.php      # Database connection & PDO/MySQLi handler
│   ├── header.php          # Modular page header
│   └── session_guard.php   # Auth validation & route access guards
│
├── sql/
│   └── schema.sql          # Primary database schema & seeds
│
├── admin_dashboard.php     # Comprehensive administrative portal
├── attendance.php          # User check-in / check-out interface
├── index.php               # Public landing page
├── install.php             # Automated database installation wizard
├── login.php               # Unified authentication view
├── logout.php              # Secure session termination script
├── submit_attendance.php   # Backend transaction handler for logs
├── user_dashboard.php      # Standard user profile & history panel
└── README.md               # Project documentation

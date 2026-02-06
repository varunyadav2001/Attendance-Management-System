# Smart Attendance Management System (Manual + Reason)

**Stack**: HTML, CSS, JavaScript (frontend) | PHP (PDO) & MySQL (backend)

## Features ✅
- Role-based auth (admin / user)
- Secure login (password hashing, prepared statements)
- Manual attendance marking (Present / Absent)
- Reason mandatory for "Absent" (client & server-side validation)
- Prevent duplicate attendance per day
- Monthly attendance reports
- Admin dashboard to view/filter records

---

## Quick install
1. Copy project folder into your web server root (e.g., `C:\xampp\htdocs\New project`).
2. Create a MySQL database named `smart_attendance` (or change DB name in `includes/db.php`).
3. Import the SQL schema: `sql/init.sql`.
4. Run `install.php` once to insert sample users and optionally initial data.
5. Set correct DB credentials in `includes/db.php`.
6. Visit `http://localhost/New%20project/` to see the login page.

---

## Notes
- DB connection uses PDO with prepared statements.
- Sessions control access: `includes/auth.php` provides helpers.
- For production, set secure DB password and enable HTTPS.

Enjoy! 💡
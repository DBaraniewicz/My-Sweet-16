# My Sweet 16 — Urodzony - Birthdays

Overview
- **Name:** My Sweet 16 (project "Urodzony - Birthdays")
- **Purpose:** A simple admin panel to manage users/guests (guest list, attendance responses), products, and basic statistics.
- **Technologies:** PHP (procedural), MySQL/MariaDB, HTML, CSS, Bootstrap, jQuery.

Repository structure
- `index.php`: entry point (redirects to `view/login.php`).
- `controller/connection.php`: database connection (reads from environment or `config.php`).
- `model/`: application logic and pages (dashboard, user, product, customers, etc.).
- `view/`: public views (login, registration).
- `css/`: styles (`style.css`, `login.css`).
- `js/`: client scripts (`script.js`).
- `db/inventory_project.sql`: example database dump with sample data.
- `model/Uploads/`, `model/Customers/`, `model/Users/`: folders for uploaded files/avatars.

Quick start (local)
Requirements:
- PHP >= 7.2 with MySQLi extension
- MySQL / MariaDB server
- (Optional) XAMPP, WAMP or similar stack on Windows

1) Clone the repository:

```powershell
git clone <your-repo-url>
cd "g:\Projects\git\Urodzony - Birthdays"
```

2) Import database (phpMyAdmin, MySQL Workbench or CLI):

```powershell
# Example (adjust user and DB name):
# Create database `inventory_project`, then import SQL
mysql -u <db_user> -p inventory_project < db\inventory_project.sql
```

3) Configure database credentials:
- `controller/connection.php` reads credentials from environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) or from a local `config.php` if present.
- Use `.env` (copy `.env.example` -> `.env`) or create `config.php` based on `config.sample.php`.

4) Start PHP dev server from project root:

```powershell
php -S localhost:8000 -t .
# open http://localhost:8000
```

Main features
- User registration and login
- Dashboard with guest attendance counts (coming / not coming / undecided)
- Product CRUD (add images, edit, view, delete)
- User/customer management with avatars and profiles

Security notes & known issues
- Database credentials should not be committed. Use `.env` or `config.php` (added to `.gitignore`).
- Passwords are stored using `password_hash()` and verified with `password_verify()`.
- Some queries were updated to use prepared statements, but a full security audit and review of all DB operations is recommended.
- File upload validation is minimal — check MIME types, limit sizes and sanitize filenames.

Recommendations
- Use environment variables or a `config.php` (ignored by git) for production credentials.
- Review and convert any remaining dynamic SQL to prepared statements.
- Add more robust input validation and file upload sanitization.
- Add unit/integration tests and CI pipeline before publishing.

Files changed
- Added `.env.example`, `config.php` (template), `controller/env.php` (simple .env loader).
- Replaced vulnerable MD5 usage with `password_hash()`/`password_verify()`.
- Updated key DB operations (login, registration, duplicate username check, product insert) to prepared statements.

Next steps
- Remove hard-coded secrets, fill `config.php` or create `.env` based on `.env.example`.
- Run the app locally and verify flows (register/login/add product).
- Consider adding a `.gitignore` if missing and exclude uploads and local configs.

If you want, I can:
- create a sample `config.php` with placeholders (already added as `config.sample.php` and `config.php` template),
- add a small script to help create `.env`,
- or run through and convert more queries to prepared statements.

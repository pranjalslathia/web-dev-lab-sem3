# GCET Jammu College Website

Simple HTML, CSS, JavaScript, PHP, and MySQL website for the GCET Jammu college assignment.

## Project Structure

- `index.html` — Home page
- `pages/` — HTML pages (`about.html`, `faculty.html`, `students.html`, `gallery.html`, `admission.html`, `login.html`, `register.html`, `forgot-password.html`, `dashboard.html`, `course.html`, `result.html`)
- `assets/css/` — Stylesheet (`style.css`)
- `assets/js/` — Vanilla JavaScript (`theme.js`, `auth.js`, `dashboard.js`, `admission.js`)
- `assets/images/` — College and faculty images
- `php/` — Procedural PHP backend (`config/database.php`, `process_admission.php`, `admin_admissions.php`)
- `database.sql` — MySQL schema (`college_db` and `admissions` table) with sample rows
- `compose.yml` — Existing Docker setup for MySQL and phpMyAdmin

## Docker & Database Setup

1. Start the existing Docker containers (MySQL runs on `127.0.0.1:3307`, phpMyAdmin on `http://localhost:8082`):
   ```bash
   docker compose up -d
   ```
2. Import `database.sql` using phpMyAdmin (`http://localhost:8082`) or the MySQL CLI:
   ```bash
   mysql -h 127.0.0.1 -P 3307 -u root < database.sql
   ```
3. Database connection settings are in `php/config/database.php`:
   - Host: `127.0.0.1`
   - Port: `3307`
   - User: `root`
   - Password: `""` (empty)
   - Database: `college_db`

## Running the Website

Start the PHP built-in development server from the project root:

```bash
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

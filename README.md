# Wildlife Rescue Network Bangladesh

Responsive PHP/MySQL portal to submit wildlife rescue incidents and let admins review reports and update case status.

## Setup
1. PHP 8.1+, MySQL 8+, Apache required (XAMPP works).
2. Import `database/schema.sql`.
3. Configure `WILDLIFE_DB_HOST`, `WILDLIFE_DB_NAME`, `WILDLIFE_DB_USER`, `WILDLIFE_DB_PASSWORD` environment variables or edit `config.php`.
4. Put this folder in the web root and open it in the browser.
5. Generate an admin password hash using `php -r "echo password_hash('YourPassword', PASSWORD_DEFAULT);"`, then insert username and hash into `admins`.

Includes input validation, prepared SQL, password hashing, session login and CSRF token checks. Never deploy with default database credentials; use HTTPS.

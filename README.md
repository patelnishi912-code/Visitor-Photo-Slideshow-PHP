# Visitor Photo Slideshow (PHP + MySQL)

## Requirements
XAMPP with PHP 8.1+, Apache, MySQL/MariaDB; PHP extensions PDO MySQL, fileinfo, mbstring and GD.

## XAMPP installation
1. Extract this folder to `C:\xampp\htdocs\Visitor-Photo-Slideshow`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose Import and import `database.sql`.
4. Check database credentials in `config/config.php` (default XAMPP root user with blank password).
5. Open `http://localhost/Visitor-Photo-Slideshow/setup_admin.php` and create the first admin using a password of at least 12 characters.
6. **Delete `setup_admin.php` immediately after creating the admin.**
7. Open `http://localhost/Visitor-Photo-Slideshow/` for visitors.
8. Visitor enters name/email, uploads photos and may choose public display consent; unchecked photos remain private.
9. Admin signs in at `/admin/login.php`, then approves eligible photos in Photo library.
10. Open `/display/slideshow.php` on the TV/computer. It polls for new approvals every 10 seconds.

## Upload limits
In XAMPP `php.ini`, set `upload_max_filesize=5M`, `post_max_size=55M`, `max_file_uploads=20`, then restart Apache.

## Important identity/privacy note
This requested build identifies visitors by email only and does not verify email ownership. Anyone who knows another visitor's email could impersonate them and access that gallery. This is acceptable only as a classroom/demo assumption. For real use, implement email OTP or magic-link verification and rate limiting. Public display requires both visitor consent and admin approval. The display URL is public; restrict it or add a display token before internet deployment.

## Production hardening
Use HTTPS, secure cookies, verified email login, rate limiting, image re-encoding/EXIF stripping, audit logs, backups, protected image delivery, and move uploads outside the web root. This is an educational starter, not a security-audited production system.

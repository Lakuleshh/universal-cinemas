# Universal Cinemas — Online Movie Booking System

A small PHP + MySQL web app I built as a university project (Malay UI). Customers can register, log in, browse movies, and book tickets. Admins manage the movie catalogue and view all bookings.

Originally built to run on USBWebserver (portable Apache + MySQL bundle). Reassembled, debugged, and modernized to run on XAMPP locally and on standard PHP hosting.

## Features
- User registration & login (session-based, two roles: admin / customer)
- Customer: browse movies, place bookings, view own booking history
- Admin: add / edit / delete movies (with image upload), see all bookings, bulk-import bookings via CSV
- Search/filter on movie list and booking list

## Tech stack
- PHP 7+ (uses `mysqli`)
- MySQL / MariaDB
- Vanilla HTML / CSS (no frontend framework)

## Project layout
```
db_conn.php             DB connection (reads env vars, falls back to localhost)
session.php             Loads the current logged-in user
schema.sql              DB schema + sample seed data
header.php / footer.php / topnav.php / topnav2.php   Shared layout
index.php / lamanutama.php                            Landing + post-login home
borang_*.php            Forms (login, register, booking, movie)
proses_*.php            Form handlers
senarai_*.php           List views
edit_*.php / delete_*.php   Admin CRUD
maklumat_wayang.php / galeri.php / hubungi.php   Info pages
uploadcsv.php           CSV bulk-upload of bookings
images/                 Static images + uploaded movie posters
upload/                 CSV upload destination
```

## Run locally (XAMPP)
1. Install [XAMPP](https://www.apachefriends.org/).
2. Copy this folder into `C:\xampp\htdocs\cinema-booking\` (or symlink).
3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Open `http://localhost/phpmyadmin`, click **Import**, choose `schema.sql` → Go.
5. Visit `http://localhost/cinema-booking/`.

### Demo accounts (from `schema.sql`)
| Role     | Email                  | Password |
|----------|------------------------|----------|
| Admin    | admin@universal.com    | `admin`  |
| Customer | user@universal.com     | `user`   |

## Deploy to InfinityFree (free PHP host)
1. Sign up at [infinityfree.net](https://infinityfree.net/) and create a hosting account → note the assigned MySQL host, username, DB name.
2. In the control panel → **MySQL Databases** → create a DB. In **phpMyAdmin**, import `schema.sql`.
3. Edit `db_conn.php` with your InfinityFree DB host / user / password / db name (or set the env vars `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` if your host supports them).
4. Upload the project via the file manager or FTP into `htdocs/`.
5. Visit your assigned URL (e.g. `https://yourname.infinityfreeapp.com`).

## Known limitations (school-project scope)
- Passwords are stored as MD5 hashes (not `password_hash`).
- Queries use string concatenation (no prepared statements / SQL-injection-hardened).
- No CSRF tokens.

These were left intact to preserve the original assignment code. They are obvious next steps if extending this beyond a portfolio piece.

## License
Personal portfolio project. Not licensed for redistribution.

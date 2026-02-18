# MusanzeRent Rental Listing Website

This project is a simple PHP/MySQL rental listing website for houses in Musanze District, Rwanda.

## Features
- Visitors browse rental houses on static HTML pages; frontend uses JS to call PHP endpoints (API) for data
- Admin area remains PHP for adding, editing, deleting listings
- Responsive mobile-first design
- Built with HTML5, CSS3, JavaScript, PHP, and MySQL

## Setup
1. Install a LAMP/LEMP stack with PHP 7+, MySQL.
2. Import `schema.sql` into MySQL to create the database and table:
   ```bash
   mysql -u root -p < schema.sql
   ```
3. Update `config.php` with your MySQL credentials.
4. Ensure `uploads/` folder is writable by the web server.
5. Place the project in your webroot (e.g., `/var/www/html/MusanzeRent`).

   The public site is built entirely with static `.html` pages (`index.html`, `listings.html`, `house.html`, etc.) which load data via JavaScript from PHP endpoints located under `/api` (`get_latest.php`, `get_listings.php`, `get_house.php`).  Server‑side PHP pages that previously generated HTML have been removed.


## Admin Login
- Username: `admin`
- Password: `password123`
  (change these in `admin/login.php` for production)

## Notes
- Images are uploaded to `uploads/` directory and referenced via relative paths.
- Forms use prepared statements and basic input sanitization.

Feel free to customize the styles, add features, or improve security as needed.
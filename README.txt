ROYAL STAY HOTEL - PDF-BASED ROOM BOOKING WEBSITE

This project follows the page names, modules, wording and general interface styling shown in the supplied "final documentation 7.pdf".
The PDF does not include a complete SQL export or all linked assets. database.sql is a supporting schema created from the column names used by the documented PHP source code, so the reconstructed pages can run.

LOCAL SETUP (XAMPP)
1. Extract royal_stay_pdf_version into C:\xampp\htdocs\
2. Open XAMPP and start Apache and MySQL.
3. Visit http://localhost/phpmyadmin
4. Choose Import and select database.sql from this folder.
5. Open http://localhost/royal_stay_pdf_version/

PAGES
- index.php : Welcome to Royal Stay Hotel, Premium Features, Why Choose Us
- login.php and register.php : User account pages
- rooms.php and booking.php : View and book rooms
- admin/login.php : Admin login
- admin/dashboard.php : Admin dashboard
- admin/add_room.php, view_rooms.php, view_users.php, view_bookings.php
- admin/update_booking.php and delete_room.php

DEMO ADMIN
Username: admin
Password: Admin@123

PUBLIC WEBSITE
The localhost address is private to your laptop. A public https:// link requires a PHP/MySQL hosting account, uploading these files, importing database.sql on that host, and configuring includes/db.php with the host database details. No public hosting account or credentials were provided, so this ZIP is not yet published online.

MYWEBSITE - PHP + MYSQL LOGIN PROJECT

IMPORTANT: This project must run through XAMPP (Apache + MySQL), not by double-clicking an HTML file.

1. Install XAMPP.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Copy the entire MyWebsite folder into:
   C:\xampp\htdocs\
4. Open this address once:
   http://localhost/MyWebsite/setup.php
   It creates the mywebsite database, users table, and a demo login account.
5. After setup succeeds, delete setup.php from the folder.
6. Open:
   http://localhost/MyWebsite/

DEMO LOGIN
Email: admin@gmail.com
Password: 12345

HOW IT WORKS
- index.php displays the login page.
- login.php checks the email and password in MySQL.
- dashboard.php is protected and opens only after successful login.
- logout.php ends the login session.
- db.php connects PHP to MySQL.
- database.sql contains the database/table creation SQL.

If your MySQL root account has a password, update $dbPass in BOTH db.php and setup.php.
The demo credentials are for local testing only. Change them before deploying a real website.

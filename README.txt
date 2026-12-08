CIVICCONNECT - STARTER PROJECT
==============================

Technology: HTML, CSS, JavaScript, PHP and MySQL
Design: Responsive blue-and-white citizen portal

WHAT IS INCLUDED
----------------
- index.php: responsive public homepage
- assets/css/style.css: complete homepage styling
- assets/js/script.js: mobile navigation
- config/database.php: PDO database connection template
- database/civicconnect.sql: initial database tables

RUN LOCALLY WITH XAMPP
----------------------
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the CivicConnect folder into:
   C:\xampp\htdocs\
4. Open phpMyAdmin:
   http://localhost/phpmyadmin
5. Select the Import tab and import:
   CivicConnect/database/civicconnect.sql
6. Check config/database.php and adjust the MySQL username/password if needed.
7. Open:
   http://localhost/CivicConnect/

IMPORTANT
---------
This is the initial homepage and database starter, not the finished full-stack
application. Login, registration, complaint submission, photo upload, tracking,
reviews and admin functions still need to be implemented and tested.

Security requirements for the next stages:
- Use password_hash() and password_verify() for passwords.
- Use prepared SQL statements for all user input.
- Add CSRF protection to forms.
- Validate uploaded file type, size and content; use random server-side filenames.
- Prevent direct execution of uploaded files.
- Enforce citizen/admin authorization on every protected page.
- Do not expose private citizen contact details publicly.
- Keep database credentials outside public web access in a production deployment.

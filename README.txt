LIFEDROP - BLOOD BANK MANAGEMENT (PHP + MySQL)

REQUIREMENTS
- XAMPP (Apache + MySQL)
- Browser
- Notepad / Notepad++

INSTALLATION
1. Extract Blood_Bank_Management.zip.
2. Copy the Blood_Bank_Management folder into: C:\xampp\htdocs\
3. Open XAMPP Control Panel. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Click Import, choose database.sql from this folder, then click Import/Go.
   (Alternatively, open SQL tab and paste database.sql.)
6. Open http://localhost/Blood_Bank_Management/

ADMIN LOGIN
Username: admin
Password: Admin@123

IMPORTANT
- Change the demo password before using this beyond a classroom demo.
- db.php uses XAMPP's common defaults: MySQL user root and blank password.
- If your MySQL password is different, edit $dbpass in db.php.
- Donor registration is public in this learning demo. Donor personal data is visible
  in search results; for real deployment, add consent, access controls and privacy protections.
- Stock values are manual inventory entries. This is an academic demo, not a medical system.
- The demo has no JavaScript dependency. Google Fonts need internet; system fonts work offline.

PAGES
index.php          Home page
login.php          Admin login
dashboard.php      Admin dashboard
logout.php         Logout
register_donor.php Donor registration
search.php         Blood group + city search
donors.php         Admin donor records
stock.php          Blood stock management
db.php             MySQL connection
auth.php           Session login protection
style.css          Glassmorphism design
database.sql       Database and tables

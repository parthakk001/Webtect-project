HOW TO RUN (XAMPP / WAMP, PHP 7.3 or newer)
1. Copy the HostelManagement folder into htdocs (XAMPP) or www (WAMP).
2. Start Apache and MySQL.
3. Open  http://localhost/HostelManagement/Model/setup.php  once.
   It creates the hostel_management_system database, all tables and demo data.
4. Open  http://localhost/HostelManagement/View/first.html  and log in:
     Manager:    MG01 / manager123
     Accountant: AC01 / account123
     Staff:      ST01 / staff123
     Student:    22-12345-1 / student123
5. Delete Model/setup.php and Model/config/setup.php after the first run.

Database user/password and session time are in Model/config.php.

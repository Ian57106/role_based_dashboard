ROLE-BASED DASHBOARD - XAMPP SETUP
=================================

REQUIREMENTS
- XAMPP with Apache and MySQL
- PHP 8.0+ recommended
- phpMyAdmin
- Visual Studio Code (optional)

INSTALLATION
1. Extract the role_based_dashboard folder into:
   C:\xampp\htdocs\

2. Open XAMPP Control Panel and start Apache and MySQL.

3. Open:
   http://localhost/phpmyadmin

4. Click the SQL tab (or create/select the database) and import:
   database/role_based_dashboard.sql

   The SQL script creates the role_based_dashboard database and its tables.

5. Check config/database.php.
   Default XAMPP settings:
   host = localhost
   database = role_based_dashboard
   username = root
   password = empty
   If your MySQL root account has a password, update the password variable.

6. Open:
   http://localhost/role_based_dashboard/

7. Register your first account. Public registration always creates a Regular User.

CREATE THE FIRST ADMINISTRATOR
For a small classroom/local demo, after registering your first account:
A. Open phpMyAdmin > role_based_dashboard > SQL.
B. Run this query, replacing 1 only if your first account has another user_id:

   UPDATE users SET role_id = 1 WHERE user_id = 1;

C. Log out and sign in again. The account will open the Admin dashboard.

CREATE STAFF AND TASKS
1. Sign in as Admin.
2. Open User management and create a staff account by choosing Staff.
3. Sign out and register/sign in with that staff account.
4. To assign a task, use phpMyAdmin > SQL and run an example query
   (replace staff user_id with the correct ID):

   INSERT INTO tasks (title, description, assigned_to, created_by, due_date)
   VALUES ('Prepare weekly report', 'Prepare and submit the weekly report.', 2, 1, '2026-12-31');

   The staff member can update the task status from My tasks.

FEATURES
- Secure password hashing with password_hash/password_verify
- PDO prepared statements
- Session authentication and session ID regeneration
- Server-side role checks
- CSRF tokens on forms
- Admin user CRUD and role assignment
- Staff task status updates limited to assigned tasks
- User profile editing
- Activity logging
- Responsive layout

NOTES
- This is a local educational starter project. Before public deployment, add
  HTTPS, stronger operational controls, backups, rate limiting, and a formal
  password reset flow.
- The first administrator is promoted manually through phpMyAdmin so that
  public registration cannot grant administrator privileges.

# CRUD_PHP
This is a simple web app made using "PHP" and "MySQL" that lets you perform all the basic CRUD operations — "Create", "Read", "Update", and "Delete".  
It’s a beginner-friendly project to understand how PHP works with databases.

What You Can Do
1. Add new user details
2. View all existing users  
3. Edit or update user information  
4. Delete a user from the list  

Basically, it’s a mini database management system built with just PHP, MySQL, HTML, and CSS.

How to Run It
1. Copy this folder into your htdocs folder (if you’re using XAMPP).  
2. Start Apache and MySQL from the XAMPP control panel.  
3. Open phpMyAdmin and create a new database:
   ```sql
   CREATE DATABASE crud_demo;

   USE crud_demo;

   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100),
       email VARCHAR(100),
       phone VARCHAR(15)
   );
````

4. Check your `db.php` file — make sure the database name and credentials are correct.
5. In your browser, go to:
   `http://localhost/php_crud/`

You’ll see a list of users and buttons to add, edit, or delete them.

Screenshot

<img width="938" height="281" alt="image" src="https://github.com/user-attachments/assets/277b8d25-f8be-43a3-b275-52af85f9dee4" />


Tools Used
1. PHP (Backend)
2. MySQL (Database)
3. HTML & CSS (Frontend)
4. XAMPP (for local testing)

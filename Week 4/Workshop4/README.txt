STUDY WITH ME - Week 4 (CRUD)

SETUP
1. Open config.php and fill in your own database name, username and password.
2. In phpMyAdmin, select your database and import/run schema.sql
   (creates the Levels and Courses tables and the 3 starter courses).
3. Upload the whole folder to your server (keep the uploads/ folder writable).
4. Open db-test.php - it should say "Connected". Then open index.php.

PAGES
index.php   - list courses (read), search by title, filter by level, pagination
add.php     - create a course (title, description, duration, level, image)
edit.php    - update a course (keeps the old image unless you upload a new one)
delete.php  - delete a course (asks for confirmation, removes its uploaded image)

# Course Notes | Course feedback portal

SENG 362 · Web Engineering · Option 4 (Education)  
Individual submission: Hamoud Nasser · University ID 202303277.

## Run with XAMPP
1. Start Apache and MySQL in the XAMPP Control Panel. Use PHP 8.1 or later with PDO MySQL enabled.
2. Copy the course-feedback folder into htdocs. In phpMyAdmin, use the server-level Import tab to run database.sql on a fresh local installation.
3. Open http://localhost/course-feedback/ and sign in as student@example.test with password CampusDemo42!
4. Select a course, add a rating from 1 to 5 and write a comment. Open the entry to edit it or use the delete confirmation to remove it.

The database connection uses DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASS. Use these environment variables when your local database credentials differ from the defaults. The seeded account is for a local course demonstration.

## Project scope
The main resource is a student's feedback entry. A student can create, list, revise and delete their own entries. Only one entry per student and course is allowed. The demonstration grade, instructor and timetable are outside the scope of this portal.

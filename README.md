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
The main resource is a student's feedback entry. A student can create, list, revise and delete their own entries. Only one entry per student and course is allowed. 

## Verify the workflow
The application requires PHP's pdo_mysql driver. The local XAMPP connection defaults to 127.0.0.1:3306, database course_feedback, user root and an empty password.

For repeatable HTTP tests, start the application with a freshly imported test database. With Python 3 installed, run the following from the application directory. The test signs in as the seeded student and creates, edits and removes a test entry.

    python tests/workflow.py http://localhost/course-feedback/index.php

## Source layout
- index.php receives requests and initializes the session.
- app/controller.php checks the requested action and form values.
- app/repository.php performs database operations using PDO.
- app/views and assets contain the HTML views, responsive styles and browser-side form validation.
- database.sql creates the schema, three courses and the sample student.
- The submission report contains the plan, wireframes, tests, Lighthouse scores and demonstration outline.

The ZIP includes the repository history as CourseFeedback.bundle. To restore it in a separate directory with Git, run:

    git clone CourseFeedback.bundle course-feedback-repo

This bundle preserves the local branches and merges. A hosted repository URL and reviewed pull requests require the account that will host the project.

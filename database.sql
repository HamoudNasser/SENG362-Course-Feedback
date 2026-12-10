CREATE DATABASE IF NOT EXISTS course_feedback CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE course_feedback;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    display_name VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(16) NOT NULL UNIQUE,
    title VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS feedback (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment VARCHAR(600) NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY one_note_per_course (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (course_id) REFERENCES courses(id),
    CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

INSERT IGNORE INTO students (id, email, display_name, password_hash) VALUES
(1, 'student@example.test', 'Demo student', '$2y$10$sKv5DaQDpq6y0HioOETqfeCnkWFKQuCYobQ1mp8JoovIAyRf66ffC');

INSERT IGNORE INTO courses (id, code, title) VALUES
(1, 'SENG 362', 'Web Engineering'),
(2, 'SENG 361', 'Engineering Software as a Service'),
(3, 'SENG 352', 'Software Architecture and Design');

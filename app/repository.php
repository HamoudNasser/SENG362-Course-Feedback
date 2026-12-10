<?php
declare(strict_types=1);

function database(): PDO
{
    static $connection;
    if (!$connection) {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'course_feedback';
        $connection = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
    }
    return $connection;
}

function accountByEmail(string $email): ?array
{
    $query = database()->prepare('SELECT id, display_name, password_hash FROM students WHERE email = ?');
    $query->execute([$email]);
    return $query->fetch() ?: null;
}

function courses(): array
{
    return database()->query('SELECT id, code, title FROM courses ORDER BY code DESC')->fetchAll();
}

function notes(int $student): array
{
    $query = database()->prepare('SELECT f.*, c.code, c.title FROM feedback f JOIN courses c ON c.id = f.course_id
        WHERE f.student_id = ? ORDER BY f.updated_at DESC, f.id DESC');
    $query->execute([$student]);
    return $query->fetchAll();
}

function noteById(int $student, int $id): ?array
{
    $query = database()->prepare('SELECT f.*, c.title, c.code FROM feedback f JOIN courses c ON c.id = f.course_id
        WHERE f.student_id = ? AND f.id = ?');
    $query->execute([$student, $id]);
    return $query->fetch() ?: null;
}

function saveNote(int $student, ?int $id, array $fields): void
{
    $params = [$fields['course_id'], $fields['rating'], $fields['comment'], $student];
    if ($id === null) {
        $sql = 'INSERT INTO feedback (course_id, rating, comment, student_id) VALUES (?, ?, ?, ?)';
    } else {
        $sql = 'UPDATE feedback SET course_id = ?, rating = ?, comment = ? WHERE student_id = ? AND id = ?';
        $params[] = $id;
    }
    database()->prepare($sql)->execute($params);
}

function deleteNote(int $student, int $id): void
{
    database()->prepare('DELETE FROM feedback WHERE student_id = ? AND id = ?')->execute([$student, $id]);
}

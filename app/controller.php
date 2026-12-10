<?php
declare(strict_types=1);

if ($action === 'login') {
    if (isset($_SESSION['student_id'])) {
        go();
    }
    $error = '';
    $email = '';
    if ($method === 'POST') {
        $email = field('email');
        $account = accountByEmail($email);
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        if ($account && password_verify($password, $account['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['student_id'] = (int)$account['id'];
            $_SESSION['name'] = $account['display_name'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            go();
        }
        http_response_code(422);
        $error = 'Check your email and password.';
    } elseif ($method !== 'GET') {
        message(405, 'Use the sign-in form to continue.');
    }
    screen('login', 'Student sign in', compact('email', 'error'));
    return;
}

$student = (int)$_SESSION['student_id'];
$methods = ['dashboard'=>'GET', 'new'=>'GET', 'edit'=>'GET', 'confirm'=>'GET',
            'create'=>'POST', 'update'=>'POST', 'delete'=>'POST', 'logout'=>'POST'];
if (!isset($methods[$action])) {
    message(404, 'This page could not be found.');
}
if ($methods[$action] !== $method) {
    header('Allow: ' . $methods[$action]);
    message(405, 'Open the corresponding form to complete this action.');
}
if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    go('index.php?action=login');
}
if ($action === 'dashboard') {
    $notice = $_SESSION['notice'] ?? '';
    unset($_SESSION['notice']);
    screen('dashboard', 'My feedback', ['rows'=>notes($student), 'notice'=>$notice]);
    return;
}
$note = null;
if (in_array($action, ['edit','confirm','update','delete'], true)) {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    $note = $id ? noteById($student, $id) : null;
    if (!$note) {
        message(404, 'This feedback entry could not be found.');
    }
}
if ($action === 'confirm') {
    screen('confirm', 'Delete feedback', ['note'=>$note]);
    return;
}
if ($action === 'delete') {
    deleteNote($student, (int)$note['id']);
    $_SESSION['notice'] = 'Feedback deleted.';
    go();
}
$options = courses();
$values = $note ?? ['course_id'=>'', 'rating'=>'', 'comment'=>''];
$errors = [];
if ($method === 'POST') {
    $values = ['course_id'=>field('course_id'), 'rating'=>field('rating'), 'comment'=>field('comment')];
    $courseIds = array_map('strval', array_column($options, 'id'));
    if (!in_array($values['course_id'], $courseIds, true)) {
        $errors[] = 'Select a course from the list.';
    }
    if (!in_array($values['rating'], ['1','2','3','4','5'], true)) {
        $errors[] = 'Select a rating from 1 to 5.';
    }
    $length = preg_match_all('/./us', $values['comment']);
    if ($length === false || $length < 10 || $length > 600) {
        $errors[] = 'Write a comment between 10 and 600 characters.';
    }
    if (!$errors) {
        try {
            saveNote($student, $note ? (int)$note['id'] : null, $values);
            $_SESSION['notice'] = $note ? 'Feedback updated.' : 'Feedback saved.';
            go();
        } catch (PDOException $exception) {
            if ((int)($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }
            $errors[] = 'You already have feedback for this course. Edit its existing entry.';
        }
    }
    http_response_code(422);
}
screen('editor', $note ? 'Edit feedback' : 'New feedback', compact('options', 'values', 'errors', 'note'));

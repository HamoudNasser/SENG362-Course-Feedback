<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Use Course Notes to record, review and update feedback on your university courses.">
  <title><?= e($heading) ?> · Course Notes</title>
  <link rel="stylesheet" href="assets/site.css">
  <script src="assets/forms.js" defer></script>
</head>
<body>
<header class="mast"><div class="bar">
  <a class="brand" href="index.php"><span aria-hidden="true" class="book"></span>Course Notes</a>
  <?php if (isset($_SESSION['student_id'])): ?>
    <div class="account"><span><?= e($_SESSION['name']) ?></span>
    <form action="index.php?action=logout" method="post"><?php csrfField(); ?><button class="quiet">Sign out</button></form></div>
  <?php else: ?><span class="mast-label">Student portal</span><?php endif; ?>
</div></header>
<main class="wrap"><?php require __DIR__ . '/' . $view . '.php'; ?></main>
</body>
</html>

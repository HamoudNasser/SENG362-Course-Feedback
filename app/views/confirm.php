<a class="back" href="index.php">Back to my feedback</a><h1>Delete feedback</h1>
<section class="card form-card"><p class="code"><?= e($note['code']) ?></p><h2><?= e($note['title']) ?></h2>
<p>This will permanently remove your rating and comment for this course.</p>
<form method="post" class="form-actions" action="index.php?action=delete&amp;id=<?= e($note['id']) ?>"><?php csrfField(); ?><button class="danger">Delete feedback</button><a href="index.php">Keep feedback</a></form></section>

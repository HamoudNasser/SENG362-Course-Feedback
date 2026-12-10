<header class="page-heading"><div><p class="eyebrow">Student workspace</p><h1>My feedback</h1></div>
<a href="index.php?action=new" class="primary">Write feedback</a></header>
<?php if ($notice): ?><p class="notice" role="status"><?= e($notice) ?></p><?php endif; ?>
<section class="entries" aria-label="Saved feedback">
<?php if (!$rows): ?>
  <div class="empty card"><h2>No feedback yet</h2><p>Your saved course ratings and comments will appear here.</p></div>
<?php else: foreach ($rows as $row): ?>
  <article class="card entry"><div class="entry-top"><span class="code"><?= e($row['code']) ?></span>
    <span class="score">Rating <strong><?= e($row['rating']) ?>/5</strong></span></div>
    <h2><?= e($row['title']) ?></h2><p class="comment"><?= e($row['comment']) ?></p>
    <div class="entry-bottom"><small>Updated <?= e(substr($row['updated_at'], 0, 10)) ?></small>
    <div class="actions"><a href="index.php?action=edit&amp;id=<?= e($row['id']) ?>">Edit<span class="sr"> <?= e($row['code']) ?> feedback</span></a>
    <a href="index.php?action=confirm&amp;id=<?= e($row['id']) ?>">Delete<span class="sr"> <?= e($row['code']) ?> feedback</span></a></div></div>
  </article>
<?php endforeach; endif; ?>
</section>

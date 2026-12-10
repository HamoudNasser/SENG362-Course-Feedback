<a class="back" href="index.php">Back to my feedback</a>
<h1><?= e($heading) ?></h1>
<div class="card form-card">
<?php if ($errors): ?><div class="error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" data-feedback action="index.php?action=<?= $note ? 'update&amp;id=' . e($note['id']) : 'create' ?>">
  <?php csrfField(); ?>
  <label for="course_id">Course</label>
  <select id="course_id" name="course_id" required>
    <option value="">Choose a course</option>
    <?php foreach ($options as $option): ?><option value="<?= e($option['id']) ?>" <?= (string)$option['id'] === (string)$values['course_id'] ? 'selected' : '' ?>><?= e($option['code']) ?> · <?= e($option['title']) ?></option><?php endforeach; ?>
  </select>
  <label for="rating">Overall rating</label>
  <select id="rating" name="rating" required>
    <option value="">Choose a rating</option>
    <?php foreach ([1=>'Poor',2=>'Fair',3=>'Good',4=>'Very good',5=>'Excellent'] as $number=>$label): ?><option value="<?= $number ?>" <?= (string)$number === (string)$values['rating'] ? 'selected' : '' ?>><?= $number ?> · <?= e($label) ?></option><?php endforeach; ?>
  </select>
  <label for="comment">Your comment</label>
  <p class="hint" id="comment-hint">Describe one thing that worked or could improve. Use 10–600 characters.</p>
  <textarea id="comment" name="comment" rows="5" aria-describedby="comment-hint" required><?= e($values['comment']) ?></textarea>
  <p class="hint count" data-count></p>
  <div class="form-actions"><button class="primary"><?= $note ? 'Save changes' : 'Save feedback' ?></button><a href="index.php">Cancel</a></div>
</form></div>

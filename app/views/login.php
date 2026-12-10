<div class="login-grid">
  <section class="intro"><p class="eyebrow">Course feedback</p>
    <h1>Your course <br>notebook.</h1>
    <p>Record what worked in class and what could improve. Revisit your feedback throughout the term.</p>
    <div class="notebook" aria-hidden="true"><div class="sheet"><span></span><i></i><i></i><i></i></div></div>
  </section>
  <section class="card login-card" aria-labelledby="login-heading">
    <h2 id="login-heading">Student sign in</h2>
    <p class="muted">Open your personal feedback list.</p>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="index.php?action=login"><?php csrfField(); ?>
      <label for="email">Email address</label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>
      <button class="primary wide">Sign in</button>
    </form>
  </section>
</div>

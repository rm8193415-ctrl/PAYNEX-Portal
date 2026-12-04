<section class="authcard">
  <h1>Log in</h1>
  <p class="muted">Manage your wallet, payment links and API keys.</p>
  <?php if ($error): ?><div class="alert" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/login" autocomplete="on">
    <?= csrf_field() ?>
    <label>Email
      <input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email" inputmode="email">
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn primary block" type="submit">Log in</button>
  </form>
  <p class="alt">New here? <a href="/signup">Create an account</a></p>
</section>

<section class="authcard">
  <h1>Create your account</h1>
  <p class="muted">Free to start. You get a wallet and dashboard right away.</p>
  <?php if ($error): ?><div class="alert" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/signup" autocomplete="on">
    <?= csrf_field() ?>
    <label>Full name
      <input type="text" name="name" value="<?= e($f['name']) ?>" required autocomplete="name" maxlength="120">
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($f['email']) ?>" required autocomplete="email" inputmode="email">
    </label>
    <label>Phone <span class="muted">(optional)</span>
      <input type="tel" name="phone" value="<?= e($f['phone']) ?>" autocomplete="tel" inputmode="tel" placeholder="01XXXXXXXXX">
    </label>
    <label>Password
      <input type="password" name="password" required minlength="8" autocomplete="new-password">
      <small class="muted">At least 8 characters.</small>
    </label>
    <label>Confirm password
      <input type="password" name="password2" required minlength="8" autocomplete="new-password">
    </label>
    <button class="btn primary block" type="submit">Create account</button>
  </form>
  <p class="alt">Already registered? <a href="/login">Log in</a></p>
</section>

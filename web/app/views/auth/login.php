<section class="card w-full max-w-md">
  <div class="mb-6 text-center">
    <h1 class="text-2xl font-semibold">Smart Parking</h1>
    <p class="mt-1 text-sm text-ink-muted">Sign in to the management system</p>
  </div>

  <?php if ($error !== null): ?>
    <div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <form action="/login" method="post" class="space-y-4">
    <div>
      <label class="label" for="username">Username</label>
      <input class="input" type="text" id="username" name="username" autocomplete="username" required autofocus>
    </div>
    <div>
      <label class="label" for="password">Password</label>
      <input class="input" type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary w-full">Sign in</button>
  </form>
</section>
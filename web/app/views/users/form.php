<?php
$isEdit = isset($user['user_id']);
$action = $isEdit ? '/users/update/' . (int) $user['user_id'] : '/users/store';
?>
<?php if ($error !== null): ?><div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div><?php endif; ?>
<form action="<?= e($action) ?>" method="post" class="card max-w-2xl space-y-4">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="label" for="full_name">Full name</label><input class="input" id="full_name" name="full_name" maxlength="100" value="<?= e($user['full_name']) ?>" required></div>
    <div><label class="label" for="username">Username</label><input class="input" id="username" name="username" maxlength="50" value="<?= e($user['username']) ?>" required></div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="label" for="email">Email (optional)</label><input class="input" type="email" id="email" name="email" maxlength="100" value="<?= e($user['email'] ?? '') ?>"></div>
    <div><label class="label" for="password"><?= $isEdit ? 'New password (optional)' : 'Password' ?></label><input class="input" type="password" id="password" name="password" minlength="8" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password"></div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="label" for="role">Role</label><select class="input" id="role" name="role"><?php foreach ($roles as $role): ?><option value="<?= e($role) ?>" <?= $user['role'] === $role ? 'selected' : '' ?>><?= e(ucfirst($role)) ?></option><?php endforeach; ?></select></div>
    <div><label class="label" for="status">Status</label><select class="input" id="status" name="status"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>" <?= $user['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></div>
  </div>
  <?php if ($isEdit): ?><p class="text-sm text-ink-muted">Leave the password blank to keep the current password.</p><?php endif; ?>
  <div class="flex gap-2"><button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add User' ?></button><a href="/users" class="btn btn-secondary">Cancel</a></div>
</form>

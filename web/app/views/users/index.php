<?php
$statusClass = ['active' => 'badge badge-success', 'inactive' => 'badge badge-neutral'];
?>
<div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
  <form action="/users" method="get" class="flex gap-2">
    <input class="input max-w-xs" name="q" value="<?= e($search) ?>" placeholder="Search name, username, or email">
    <button class="btn btn-secondary">Search</button>
  </form>
  <a href="/users/create" class="btn btn-primary" data-user-create>+ Add User</a>
</div>
<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Last login</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
      <?php if (!$users): ?><tr><td colspan="7" class="text-center text-ink-muted py-8">No active users found.</td></tr><?php endif; ?>
      <?php foreach ($users as $user): ?>
        <tr>
          <td class="font-medium"><?= e($user['full_name']) ?></td>
          <td><?= e($user['username']) ?></td>
          <td><?= e($user['email'] ?? '-') ?></td>
          <td><?= e(ucfirst($user['role'])) ?></td>
          <td><span class="<?= $statusClass[$user['status']] ?? 'badge badge-neutral' ?>"><?= e($user['status']) ?></span></td>
          <td><?= e($user['last_login_at'] ?? 'Never') ?></td>
          <td class="text-right">
            <a href="/users/edit/<?= (int) $user['user_id'] ?>"
               class="btn btn-secondary"
               data-user-edit
               data-user-id="<?= (int) $user['user_id'] ?>"
               data-user-full-name="<?= e($user['full_name']) ?>"
               data-user-username="<?= e($user['username']) ?>"
               data-user-email="<?= e($user['email'] ?? '') ?>"
               data-user-role="<?= e($user['role']) ?>"
               data-user-status="<?= e($user['status']) ?>">Edit</a>
            <button type="button" class="btn btn-danger" data-archive-trigger data-archive-url="/users/delete/<?= (int) $user['user_id'] ?>" data-archive-name="<?= e($user['username']) ?>">Archive</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/create-modal.php'; ?>
<?php require __DIR__ . '/edit-modal.php'; ?>
<?php require __DIR__ . '/../shared/archive-modal.php'; ?>
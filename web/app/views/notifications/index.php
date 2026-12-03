<?php
$severityClasses = [
    'info' => 'badge badge-neutral',
    'warning' => 'badge badge-warning',
    'critical' => 'badge badge-danger',
];
?>
<p class="mb-4 text-sm text-ink-muted">Alerts and system notifications. Showing the latest 100 matching items.</p>

<?php if (!empty($statusMessage)): ?>
  <div class="card mb-4 border-emerald-200 bg-emerald-50 text-sm text-emerald-800" role="status">
    <?= e($statusMessage) ?>
  </div>
<?php endif; ?>

<div class="card mb-4">
  <form action="/notifications" method="get" class="flex flex-wrap items-end gap-3">
    <div>
      <label class="label" for="notification-severity">Severity</label>
      <select class="input" id="notification-severity" name="severity">
        <option value="">All severities</option>
        <?php foreach ($severities as $severity): ?>
          <option value="<?= e($severity) ?>" <?= $filters['severity'] === $severity ? 'selected' : '' ?>><?= e(ucfirst($severity)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="label" for="notification-type">Type</label>
      <select class="input" id="notification-type" name="type">
        <option value="">All types</option>
        <?php foreach ($types as $type): ?>
          <option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e(ucfirst(str_replace('_', ' ', $type))) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="label" for="notification-read">Read status</label>
      <select class="input" id="notification-read" name="read">
        <option value="">All</option>
        <?php foreach ($readStates as $readState): ?>
          <option value="<?= e($readState) ?>" <?= $filters['read'] === $readState ? 'selected' : '' ?>><?= e(ucfirst($readState)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary">Filter notifications</button>
    <a href="/notifications" class="btn btn-secondary">Clear</a>
  </form>
</div>

<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead><tr><th>Created</th><th>Severity</th><th>Type</th><th>Notification</th><th>Device</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php if (!$notifications): ?>
        <tr><td colspan="7" class="py-8 text-center text-ink-muted">No notifications match these filters.</td></tr>
      <?php endif; ?>
      <?php foreach ($notifications as $notification): ?>
        <tr>
          <td><?= e($notification['created_at']) ?></td>
          <td><span class="<?= $severityClasses[$notification['severity']] ?? 'badge badge-neutral' ?>"><?= e(ucfirst($notification['severity'])) ?></span></td>
          <td><?= e(ucfirst(str_replace('_', ' ', $notification['type']))) ?></td>
          <td>
            <p class="font-medium"><?= e($notification['title']) ?></p>
            <p class="text-sm text-ink-muted"><?= e($notification['message']) ?></p>
          </td>
          <td><?= e($notification['device_name'] ?? '-') ?></td>
          <td><?= (int) $notification['is_read'] === 1 ? 'Read' : 'Unread' ?></td>
          <td>
            <form action="/notifications/read-state/<?= (int) $notification['notification_id'] ?>" method="post">
              <input type="hidden" name="read" value="<?= (int) $notification['is_read'] === 1 ? 'unread' : 'read' ?>">
              <button class="btn btn-secondary" type="submit">
                <?= (int) $notification['is_read'] === 1 ? 'Mark unread' : 'Mark read' ?>
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
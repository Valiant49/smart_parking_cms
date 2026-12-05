<?php
$recordStatusClasses = [
    'active' => 'badge badge-success',
    'completed' => 'badge badge-neutral',
    'cancelled' => 'badge badge-danger',
];
?>
<p class="mb-4 text-sm text-ink-muted">Read-only parking sessions. Showing the latest 100 matching records.</p>

<div class="mb-4">
  <form action="/records" method="get" class="flex flex-wrap items-end gap-3">
    <div>
      <label class="label" for="record-search">Search</label>
      <input class="input w-64" id="record-search" name="q" value="<?= e($filters['q']) ?>" placeholder="Plate, card UID, or slot">
    </div>
    <div>
      <label class="label" for="record-status">Status</label>
      <select class="input" id="record-status" name="status">
        <option value="">All statuses</option>
        <?php foreach ($statuses as $status): ?>
          <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="label" for="record-from">From</label>
      <input class="input" type="date" id="record-from" name="from" value="<?= e($filters['from']) ?>">
    </div>
    <div>
      <label class="label" for="record-to">To</label>
      <input class="input" type="date" id="record-to" name="to" value="<?= e($filters['to']) ?>">
    </div>
    <button class="btn btn-primary">Filter records</button>
    <a href="/records" class="btn btn-secondary">Clear</a>
  </form>
</div>

<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead>
      <tr><th>Record</th><th>Vehicle</th><th>Card UID</th><th>Slot</th><th>Time in</th><th>Time out</th><th>Duration</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php if (!$records): ?>
        <tr><td colspan="8" class="py-8 text-center text-ink-muted">No parking records match these filters.</td></tr>
      <?php endif; ?>
      <?php foreach ($records as $record): ?>
        <tr>
          <td>#<?= (int) $record['record_id'] ?></td>
          <td><?= e($record['plate_number']) ?></td>
          <td><?= e($record['card_uid'] ?? '-') ?></td>
          <td><?= e($record['slot_number'] ?? '-') ?></td>
          <td><?= e($record['time_in']) ?></td>
          <td><?= e($record['time_out'] ?? 'Still parked') ?></td>
          <td><?= $record['duration_min'] === null ? '-' : (int) $record['duration_min'] . ' min' ?></td>
          <td><span class="<?= $recordStatusClasses[$record['status']] ?? 'badge badge-neutral' ?>"><?= e(ucfirst($record['status'])) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
$resultClasses = ['granted' => 'badge badge-success', 'denied' => 'badge badge-danger'];
$eventClasses = ['entry' => 'badge badge-warning', 'exit' => 'badge badge-neutral'];
?>
<p class="mb-4 text-sm text-ink-muted">
  Read-only event history recorded in the database. Events will appear here when device/API integration writes sensor readings.
</p>

<div class="card mb-4">
  <form action="/logs" method="get" class="flex flex-wrap items-end gap-3">
    <div>
      <label class="label" for="log-date">Date</label>
      <input class="input" type="date" id="log-date" name="date" value="<?= e($filters['date']) ?>">
    </div>
    <div>
      <label class="label" for="log-result">Result</label>
      <select class="input" id="log-result" name="result">
        <option value="">All results</option>
        <?php foreach ($results as $result): ?>
          <option value="<?= e($result) ?>" <?= $filters['result'] === $result ? 'selected' : '' ?>>
            <?= e(ucfirst($result)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="label" for="log-event-type">Event type</label>
      <select class="input" id="log-event-type" name="event_type">
        <option value="">All event types</option>
        <?php foreach ($eventTypes as $eventType): ?>
          <option value="<?= e($eventType) ?>" <?= $filters['event_type'] === $eventType ? 'selected' : '' ?>>
            <?= e(ucfirst($eventType)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary">Filter logs</button>
    <a href="/logs" class="btn btn-secondary">Clear</a>
  </form>
</div>

<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead>
      <tr>
        <th>Date and time</th>
        <th>Event</th>
        <th>Result</th>
        <th>Card UID</th>
        <th>Vehicle</th>
        <th>Device</th>
        <th>Details</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$logs): ?>
        <tr>
          <td colspan="7" class="py-8 text-center text-ink-muted">
            No entry/exit events match these filters.
          </td>
        </tr>
      <?php endif; ?>
      <?php foreach ($logs as $log): ?>
        <tr>
          <td><?= e($log['logged_at']) ?></td>
          <td><span class="<?= $eventClasses[$log['event_type']] ?? 'badge badge-neutral' ?>"><?= e(ucfirst($log['event_type'])) ?></span></td>
          <td><span class="<?= $resultClasses[$log['access_result']] ?? 'badge badge-neutral' ?>"><?= e(ucfirst($log['access_result'])) ?></span></td>
          <td><?= e($log['card_uid_scanned']) ?></td>
          <td><?= e($log['plate_number'] ?? '-') ?></td>
          <td><?= e($log['device_name'] ?? '-') ?></td>
          <td><?= e($log['denial_reason'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
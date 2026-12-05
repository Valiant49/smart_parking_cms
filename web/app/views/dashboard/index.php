<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
  <?php foreach ([
      'Total slots' => (int) $summary['slots']['total'],
      'Available slots' => (int) $summary['slots']['available'],
      'Occupied slots' => (int) $summary['slots']['occupied'],
      'Active vehicles' => $summary['active_vehicles'],
      'Active parking sessions' => $summary['active_sessions'],
      'Total transactions' => $summary['total_transactions'],
      'Online devices' => $summary['online_devices'],
      'Denied scans today' => $summary['denied_today'],
  ] as $label => $count): ?>
    <div class="card">
      <p class="text-sm text-ink-muted"><?= e($label) ?></p>
      <p class="text-3xl font-semibold"><?= (int) $count ?></p>
    </div>
  <?php endforeach; ?>
</div>

<section class="card mb-6 border-amber-200 bg-amber-50/70">
  <div class="mb-4 flex items-center justify-between gap-3">
    <div>
      <h2 class="font-semibold text-amber-950">Unauthorized access alerts</h2>
      <p class="mt-1 text-sm text-ink-muted">Most recent denied RFID scans.</p>
    </div>
    <a href="/logs?result=denied" class="btn btn-secondary">View denied scans</a>
  </div>
  <?php if (!$unauthorizedEvents): ?>
    <p class="rounded-xl bg-white/70 px-4 py-5 text-center text-sm text-ink-muted">No denied access attempts recorded.</p>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="data-table">
        <thead><tr><th>Time</th><th>Card UID</th><th>Vehicle</th><th>Event</th><th>Reason</th><th>Reader</th></tr></thead>
        <tbody>
          <?php foreach ($unauthorizedEvents as $event): ?>
            <tr>
              <td><?= e($event['logged_at']) ?></td>
              <td class="font-medium"><?= e($event['card_uid_scanned']) ?></td>
              <td><?= e($event['plate_number'] ?? '-') ?></td>
              <td><?= e(ucfirst($event['event_type'])) ?></td>
              <td><?= e(ucfirst(str_replace('_', ' ', $event['denial_reason'] ?? 'unknown'))) ?></td>
              <td><?= e($event['device_name'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<section class="card p-0 overflow-x-auto">
  <div class="border-b border-line px-5 py-4">
    <h2 class="font-semibold">Recent entry/exit events</h2>
    <p class="mt-1 text-sm text-ink-muted">Read-only data from recorded device events.</p>
  </div>
  <table class="data-table">
    <thead>
      <tr><th>Date and time</th><th>Event</th><th>Result</th><th>Card UID</th><th>Vehicle</th><th>Device</th></tr>
    </thead>
    <tbody>
      <?php if (!$recentEvents): ?>
        <tr><td colspan="6" class="py-8 text-center text-ink-muted">No entry/exit events have been recorded.</td></tr>
      <?php endif; ?>
      <?php foreach ($recentEvents as $event): ?>
        <tr>
          <td><?= e($event['logged_at']) ?></td>
          <td><?= e(ucfirst($event['event_type'])) ?></td>
          <td><?= e(ucfirst($event['access_result'])) ?></td>
          <td><?= e($event['card_uid_scanned']) ?></td>
          <td><?= e($event['plate_number'] ?? '-') ?></td>
          <td><?= e($event['device_name'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<p class="mb-4 text-sm text-ink-muted">Parking sessions and access events recorded during the selected period.</p>

<?php if ($error !== null): ?>
  <div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <form action="/reports" method="get" class="flex flex-wrap items-end gap-3">
    <div>
      <label class="label" for="report-from">From</label>
      <input class="input" type="date" id="report-from" name="from" value="<?= e($filters['from']) ?>" required>
    </div>
    <div>
      <label class="label" for="report-to">To</label>
      <input class="input" type="date" id="report-to" name="to" value="<?= e($filters['to']) ?>" required>
    </div>
    <div>
      <label class="label" for="report-period">Summary</label>
      <select class="input" id="report-period" name="period">
        <?php foreach (['day' => 'Daily', 'week' => 'Weekly', 'month' => 'Monthly'] as $value => $label): ?>
          <option value="<?= e($value) ?>" <?= $filters['period'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary">Generate report</button>
  </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
  <?php foreach ([
      'Parking sessions' => (int) $parking['total'],
      'Active sessions started in range' => (int) $parking['active'],
      'Completed sessions' => (int) $parking['completed'],
      'Cancelled sessions' => (int) $parking['cancelled'],
      'Access events' => (int) $access['total'],
      'Denied events' => (int) $access['denied'],
  ] as $label => $value): ?>
    <div class="card">
      <p class="text-sm text-ink-muted"><?= e($label) ?></p>
      <p class="text-3xl font-semibold"><?= (int) $value ?></p>
    </div>
  <?php endforeach; ?>
  <div class="card">
    <p class="text-sm text-ink-muted">Average completed duration</p>
    <p class="text-3xl font-semibold"><?= $parking['average_minutes'] === null ? '-' : number_format((float) $parking['average_minutes'], 1) . ' min' ?></p>
  </div>
</div>

<?php
$occupancyTotal = array_sum(array_map(static fn(array $row): int => (int) $row['total'], $occupancy));
$occupancyMax = max(1, ...array_map(static fn(array $row): int => (int) $row['total'], $occupancy ?: [['total' => 0]]));
$peakMax = max(1, ...array_map(static fn(array $row): int => (int) $row['total'], $peakHours ?: [['total' => 0]]));
$slotStatusClasses = [
    'available' => 'report-bar-success',
    'occupied' => 'report-bar-danger',
    'reserved' => 'report-bar-warning',
    'maintenance' => 'report-bar-neutral',
];
?>
<div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-6">
  <section class="card">
    <div class="mb-5">
      <h2 class="font-semibold">Current slot occupancy</h2>
      <p class="mt-1 text-sm text-ink-muted"><?= $occupancyTotal ?> active parking slots</p>
    </div>
    <?php if (!$occupancy): ?>
      <p class="text-sm text-ink-muted">No parking slots are configured.</p>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($occupancy as $row): ?>
          <?php $width = (int) round(((int) $row['total'] / $occupancyMax) * 100); ?>
          <div>
            <div class="mb-1.5 flex justify-between text-sm">
              <span class="font-medium"><?= e(ucfirst($row['status'])) ?></span>
              <span class="text-ink-muted"><?= (int) $row['total'] ?></span>
            </div>
            <div class="report-bar-track" role="img"
                 aria-label="<?= e(ucfirst($row['status'])) ?>: <?= (int) $row['total'] ?> slots">
              <span class="report-bar <?= $slotStatusClasses[$row['status']] ?? 'report-bar-neutral' ?>"
                    style="width: <?= $width ?>%"></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="card">
    <div class="mb-5">
      <h2 class="font-semibold">Peak parking arrival hours</h2>
      <p class="mt-1 text-sm text-ink-muted">Sessions started within the selected date range.</p>
    </div>
    <?php if (!$peakHours): ?>
      <p class="text-sm text-ink-muted">No parking sessions were recorded in this period.</p>
    <?php else: ?>
      <div class="space-y-3">
        <?php foreach ($peakHours as $row): ?>
          <?php $width = (int) round(((int) $row['total'] / $peakMax) * 100); ?>
          <div class="grid grid-cols-[3.5rem_1fr_2rem] items-center gap-3 text-xs">
            <span class="font-medium text-ink-muted"><?= e(sprintf('%02d:00', (int) $row['hour_of_day'])) ?></span>
            <div class="report-bar-track" role="img"
                 aria-label="<?= e(sprintf('%02d:00 - %d sessions', (int) $row['hour_of_day'], (int) $row['total'])) ?>">
              <span class="report-bar report-bar-brand" style="width: <?= $width ?>%"></span>
            </div>
            <span class="text-right font-semibold"><?= (int) $row['total'] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>

<div class="card p-0 overflow-x-auto">
  <div class="border-b border-line px-5 py-4">
    <h2 class="font-semibold"><?= e($periodLabel) ?> activity</h2>
  </div>
  <table class="data-table">
    <thead><tr><th>Period start</th><th>Sessions</th><th>Completed</th><th>Access events</th><th>Denied</th></tr></thead>
    <tbody>
      <?php if (!$daily): ?>
        <tr><td colspan="5" class="py-8 text-center text-ink-muted">No report data for this period.</td></tr>
      <?php endif; ?>
      <?php foreach ($daily as $date => $row): ?>
        <tr>
          <td><?= e($date) ?></td>
          <td><?= (int) $row['parking_total'] ?></td>
          <td><?= (int) $row['completed'] ?></td>
          <td><?= (int) $row['access_total'] ?></td>
          <td><?= (int) $row['denied'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
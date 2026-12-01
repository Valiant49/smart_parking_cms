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

<div class="card p-0 overflow-x-auto">
  <div class="border-b border-line px-5 py-4">
    <h2 class="font-semibold">Daily activity</h2>
  </div>
  <table class="data-table">
    <thead><tr><th>Date</th><th>Sessions</th><th>Completed</th><th>Access events</th><th>Denied</th></tr></thead>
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
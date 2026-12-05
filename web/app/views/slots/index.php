<?php
$statusClass = ['available' => 'badge badge-success', 'occupied' => 'badge badge-danger', 'reserved' => 'badge badge-warning', 'maintenance' => 'badge badge-neutral'];
?>
<div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
  <form action="/slots" method="get" class="flex gap-2">
    <input class="input max-w-xs" name="q" value="<?= e($search) ?>" placeholder="Search slot or sensor">
    <button class="btn btn-secondary">Search</button>
  </form>
  <a href="/slots/create" class="btn btn-primary">+ Add Slot</a>
</div>
<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead><tr><th>Slot</th><th>Sensor</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
      <?php if (!$slots): ?><tr><td colspan="4" class="text-center text-ink-muted py-8">No active parking slots found.</td></tr><?php endif; ?>
      <?php foreach ($slots as $slot): ?>
        <tr>
          <td class="font-medium"><?= e($slot['slot_number']) ?></td>
          <td><?= e($slot['sensor_name'] ?? 'Unassigned') ?></td>
          <td><span class="<?= $statusClass[$slot['status']] ?? 'badge badge-neutral' ?>"><?= e($slot['status']) ?></span></td>
          <td class="text-right">
            <a href="/slots/edit/<?= (int) $slot['slot_id'] ?>" class="btn btn-secondary">Edit</a>
            <button type="button" class="btn btn-danger" data-archive-trigger data-archive-url="/slots/delete/<?= (int) $slot['slot_id'] ?>" data-archive-name="<?= e($slot['slot_number']) ?>">Archive</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../shared/archive-modal.php'; ?>
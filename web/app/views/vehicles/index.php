<?php
/**
 * @var array  $vehicles
 * @var string $search
 */
$statusClass = [
    'active'    => 'badge badge-success',
    'suspended' => 'badge badge-warning',
    'blocked'   => 'badge badge-danger',
];
?>
<div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
  <form action="/vehicles" method="get" class="flex gap-2">
    <input class="input max-w-xs" name="q" value="<?= e($search) ?>" placeholder="Search plate, owner, or vehicle">
    <button class="btn btn-secondary">Search</button>
  </form>
  <a href="/vehicles/create" class="btn btn-primary">+ Add Vehicle</a>
</div>

<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead>
      <tr><th>Plate</th><th>Owner</th><th>Vehicle</th><th>Contact</th><th>Status</th><th class="text-right">Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($vehicles)): ?>
        <tr><td colspan="6" class="text-center text-ink-muted py-8">No active vehicles found.</td></tr>
      <?php endif; ?>

      <?php foreach ($vehicles as $v): ?>
        <tr>
          <td class="font-medium"><?= e($v['plate_number']) ?></td>
          <td><?= e($v['owner_name']) ?></td>
          <td><?= e(trim(($v['brand'] ?? '') . ' ' . ($v['model'] ?? '')) ?: ucfirst($v['vehicle_type'])) ?></td>
          <td><?= e($v['owner_contact'] ?? '-') ?></td>
          <td><span class="<?= $statusClass[$v['status']] ?? 'badge badge-neutral' ?>"><?= e($v['status']) ?></span></td>
          <td class="text-right whitespace-nowrap">
            <a href="/vehicles/edit/<?= (int) $v['vehicle_id'] ?>" class="btn btn-secondary">Edit</a>
            <button type="button" class="btn btn-danger" data-archive-trigger
                    data-archive-url="/vehicles/delete/<?= (int) $v['vehicle_id'] ?>"
                    data-archive-name="<?= e($v['plate_number']) ?>">Archive</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../shared/archive-modal.php'; ?>

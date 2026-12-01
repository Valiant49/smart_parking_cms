<?php
$statusClass = ['active' => 'badge badge-success', 'inactive' => 'badge badge-neutral', 'lost' => 'badge badge-warning', 'blocked' => 'badge badge-danger'];
?>
<div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
  <form action="/rfid-cards" method="get" class="flex gap-2">
    <input class="input max-w-xs" name="q" value="<?= e($search) ?>" placeholder="Search UID, plate, or owner">
    <button class="btn btn-secondary">Search</button>
  </form>
  <a href="/rfid-cards/create" class="btn btn-primary">+ Add RFID Card</a>
</div>
<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead><tr><th>Card UID</th><th>Vehicle</th><th>Owner</th><th>Issued</th><th>Expires</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
      <?php if (!$cards): ?><tr><td colspan="7" class="text-center text-ink-muted py-8">No active RFID cards found.</td></tr><?php endif; ?>
      <?php foreach ($cards as $card): ?>
        <tr>
          <td class="font-medium"><?= e($card['card_uid']) ?></td>
          <td><?= e($card['plate_number'] ?? 'Unassigned') ?></td>
          <td><?= e($card['owner_name'] ?? '-') ?></td>
          <td><?= e($card['issued_at'] ?? '-') ?></td>
          <td><?= e($card['expires_at'] ?? '-') ?></td>
          <td><span class="<?= $statusClass[$card['status']] ?? 'badge badge-neutral' ?>"><?= e($card['status']) ?></span></td>
          <td class="text-right">
            <a href="/rfid-cards/edit/<?= (int) $card['card_id'] ?>" class="btn btn-secondary">Edit</a>
            <button type="button" class="btn btn-danger" data-archive-trigger data-archive-url="/rfid-cards/delete/<?= (int) $card['card_id'] ?>" data-archive-name="<?= e($card['card_uid']) ?>">Archive</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../shared/archive-modal.php'; ?>
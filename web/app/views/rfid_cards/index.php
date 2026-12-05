<?php
$statusClass = ['active' => 'badge badge-success', 'inactive' => 'badge badge-neutral', 'lost' => 'badge badge-warning', 'blocked' => 'badge badge-danger'];
?>
<?php if (!empty($statusMessage)): ?>
  <div class="card mb-4 border-emerald-200 bg-emerald-50 text-sm text-emerald-800" role="status">
    <?= e($statusMessage) ?>
  </div>
<?php endif; ?>

<div class="mb-4 flex flex-wrap items-end justify-between gap-3">
  <div>
    <h2 class="text-lg font-semibold">Access cards</h2>
    <p class="mt-1 text-sm text-ink-muted">Lost or blocked cards are denied at the gate. Edit a card to restore access.</p>
  </div>
  <a href="/rfid-cards/create" class="btn btn-primary">+ Add RFID Card</a>
</div>
<div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
  <form action="/rfid-cards" method="get" class="flex gap-2">
    <input class="input max-w-xs" name="q" value="<?= e($search) ?>" placeholder="Search UID, plate, or owner">
    <button class="btn btn-secondary">Search</button>
  </form>
</div>
<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead><tr><th>Card UID</th><th>Vehicle</th><th>Owner</th><th>Issued</th><th>Expires</th><th>Status</th><th>Access controls</th><th class="text-right">Actions</th></tr></thead>
    <tbody>
      <?php if (!$cards): ?><tr><td colspan="8" class="text-center text-ink-muted py-8">No active RFID cards found.</td></tr><?php endif; ?>
      <?php foreach ($cards as $card): ?>
        <tr>
          <td class="font-medium"><?= e($card['card_uid']) ?></td>
          <td><?= e($card['plate_number'] ?? 'Unassigned') ?></td>
          <td><?= e($card['owner_name'] ?? '-') ?></td>
          <td><?= e($card['issued_at'] ?? '-') ?></td>
          <td><?= e($card['expires_at'] ?? '-') ?></td>
          <td><span class="<?= $statusClass[$card['status']] ?? 'badge badge-neutral' ?>"><?= e($card['status']) ?></span></td>
          <td>
            <div class="flex flex-wrap gap-1.5">
              <?php foreach (['lost' => 'Mark lost', 'blocked' => 'Block'] as $targetStatus => $label): ?>
                <?php if ($card['status'] !== $targetStatus): ?>
                  <form action="/rfid-cards/status/<?= (int) $card['card_id'] ?>"
                        method="post" class="inline" data-card-status-form
                        data-card-uid="<?= e($card['card_uid']) ?>"
                        data-card-status="<?= e($targetStatus) ?>">
                    <input type="hidden" name="status" value="<?= e($targetStatus) ?>">
                    <button class="btn <?= $targetStatus === 'lost' ? 'btn-secondary' : 'btn-danger' ?>"
                            type="submit"><?= e($label) ?></button>
                  </form>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </td>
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
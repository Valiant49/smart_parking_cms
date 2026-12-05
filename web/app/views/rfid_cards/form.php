<?php
$isEdit = isset($card['card_id']);
$action = $isEdit ? '/rfid-cards/update/' . (int) $card['card_id'] : '/rfid-cards/store';
?>
<?php if ($error !== null): ?><div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div><?php endif; ?>
<form action="<?= e($action) ?>" method="post" class="card max-w-2xl space-y-4">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="label" for="card_uid">Card UID</label><input class="input" id="card_uid" name="card_uid" maxlength="20" value="<?= e($card['card_uid']) ?>" required></div>
    <div><label class="label" for="status">Status</label><select class="input" id="status" name="status"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>" <?= $card['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></div>
  </div>
  <div>
    <label class="label" for="vehicle_id">Assigned vehicle (optional)</label>
    <select class="input" id="vehicle_id" name="vehicle_id">
      <option value="">Unassigned / in stock</option>
      <?php foreach ($vehicles as $vehicle): ?>
        <option value="<?= (int) $vehicle['vehicle_id'] ?>" <?= (string) ($card['vehicle_id'] ?? '') === (string) $vehicle['vehicle_id'] ? 'selected' : '' ?>>
          <?= e($vehicle['plate_number'] . ' - ' . $vehicle['owner_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="label" for="issued_at">Issued date</label><input class="input" type="date" id="issued_at" name="issued_at" value="<?= e($card['issued_at'] ?? '') ?>"></div>
    <div><label class="label" for="expires_at">Expiry date</label><input class="input" type="date" id="expires_at" name="expires_at" value="<?= e($card['expires_at'] ?? '') ?>"></div>
  </div>
  <div class="flex gap-2"><button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Card' ?></button><a href="/rfid-cards" class="btn btn-secondary">Cancel</a></div>
</form>

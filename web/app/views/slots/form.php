<?php
$isEdit = isset($slot['slot_id']);
$action = $isEdit ? '/slots/update/' . (int) $slot['slot_id'] : '/slots/store';
?>
<?php if ($error !== null): ?><div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div><?php endif; ?>
<form action="<?= e($action) ?>" method="post" class="card max-w-xl space-y-4">
  <div><label class="label" for="slot_number">Slot number</label><input class="input" id="slot_number" name="slot_number" maxlength="10" value="<?= e($slot['slot_number']) ?>" required></div>
  <div>
    <label class="label" for="sensor_id">Ultrasonic sensor (optional)</label>
    <select class="input" id="sensor_id" name="sensor_id">
      <option value="">Unassigned</option>
      <?php foreach ($sensors as $sensor): ?>
        <option value="<?= (int) $sensor['device_id'] ?>" <?= (string) ($slot['sensor_id'] ?? '') === (string) $sensor['device_id'] ? 'selected' : '' ?>><?= e($sensor['device_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="label" for="status">Status</label>
    <select class="input" id="status" name="status"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>" <?= $slot['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select>
  </div>
  <div class="flex gap-2"><button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Slot' ?></button><a href="/slots" class="btn btn-secondary">Cancel</a></div>
</form>

<?php
$isEdit = isset($device['device_id']);
$action = $isEdit ? '/devices/update/' . (int) $device['device_id'] : '/devices/store';
?>
<?php if ($error !== null): ?>
  <div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form action="<?= e($action) ?>" method="post" class="card max-w-2xl space-y-4">
  <div>
    <label class="label" for="device_name">Device name</label>
    <input class="input" id="device_name" name="device_name" maxlength="60" value="<?= e($device['device_name']) ?>" required>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="label" for="device_type">Device type</label>
      <select class="input" id="device_type" name="device_type" required>
        <?php foreach ($deviceTypes as $type): ?>
          <option value="<?= e($type) ?>" <?= $device['device_type'] === $type ? 'selected' : '' ?>>
            <?= e(ucfirst(str_replace('_', ' ', $type))) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="label" for="status">Status</label>
      <select class="input" id="status" name="status" required>
        <?php foreach ($deviceStatuses as $status): ?>
          <option value="<?= e($status) ?>" <?= $device['status'] === $status ? 'selected' : '' ?>>
            <?= e(ucfirst($status)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="label" for="location">Location</label>
      <input class="input" id="location" name="location" maxlength="60" value="<?= e($device['location'] ?? '') ?>" placeholder="e.g. Entrance">
    </div>
    <div>
      <label class="label" for="ip_address">IP address</label>
      <input class="input" id="ip_address" name="ip_address" value="<?= e($device['ip_address'] ?? '') ?>" placeholder="Optional IPv4 or IPv6">
    </div>
  </div>

  <div>
    <label class="label" for="firmware_version">Firmware version</label>
    <input class="input max-w-sm" id="firmware_version" name="firmware_version" maxlength="20" value="<?= e($device['firmware_version'] ?? '') ?>" placeholder="e.g. 1.0.0">
  </div>

  <?php if ($isEdit): ?>
    <p class="text-sm text-ink-muted">
      API key: <?= !empty($device['api_key_configured']) ? 'configured (value hidden)' : 'not configured' ?>.
      Last seen: <?= e($device['last_seen_at'] ?? 'Never') ?>.
    </p>
  <?php else: ?>
    <p class="text-sm text-ink-muted">
      New devices start offline. API-key provisioning and live hardware communication are not enabled yet.
    </p>
  <?php endif; ?>

  <div class="flex gap-2">
    <button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Device' ?></button>
    <a href="/devices" class="btn btn-secondary">Cancel</a>
  </div>
</form>

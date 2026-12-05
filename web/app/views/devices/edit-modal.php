<?php
$modalDevice = $editDevice ?? [
    'device_id' => 0,
    'device_name' => '',
    'device_type' => 'controller',
    'location' => '',
    'ip_address' => '',
    'firmware_version' => '',
    'status' => 'offline',
    'api_key_configured' => false,
    'last_seen_at' => null,
];
?>
<dialog id="device-edit-dialog" data-open="<?= $editError !== null ? 'true' : 'false' ?>" class="fixed inset-0 m-0 h-screen max-h-none w-screen max-w-none border-0 bg-transparent p-4 backdrop:bg-slate-950/50">
  <div class="mx-auto mt-6 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-card bg-surface p-6 shadow-xl">
    <div class="mb-5">
      <h2 class="text-xl font-semibold">Edit Device</h2>
    </div>

    <?php if ($editError !== null): ?>
      <div class="card border-danger text-danger mb-4" role="alert"><?= e($editError) ?></div>
    <?php endif; ?>

    <form id="device-edit-form" action="/devices/update/<?= (int) $modalDevice['device_id'] ?>" method="post" class="space-y-4">
      <div>
        <label class="label" for="edit-device-name">Device name</label>
        <input class="input" id="edit-device-name" name="device_name" maxlength="60" value="<?= e($modalDevice['device_name']) ?>" required>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="label" for="edit-device-type">Device type</label>
          <select class="input" id="edit-device-type" name="device_type" required>
            <?php foreach ($deviceTypes as $type): ?>
              <option value="<?= e($type) ?>" <?= $modalDevice['device_type'] === $type ? 'selected' : '' ?>>
                <?= e(ucfirst(str_replace('_', ' ', $type))) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="label" for="edit-device-status">Status</label>
          <select class="input" id="edit-device-status" name="status" required>
            <?php foreach ($deviceStatuses as $status): ?>
              <option value="<?= e($status) ?>" <?= $modalDevice['status'] === $status ? 'selected' : '' ?>>
                <?= e(ucfirst($status)) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="label" for="edit-device-location">Location</label>
          <input class="input" id="edit-device-location" name="location" maxlength="60" value="<?= e($modalDevice['location'] ?? '') ?>" placeholder="e.g. Entrance">
        </div>
        <div>
          <label class="label" for="edit-device-ip-address">IP address</label>
          <input class="input" id="edit-device-ip-address" name="ip_address" value="<?= e($modalDevice['ip_address'] ?? '') ?>" placeholder="Optional IPv4 or IPv6">
        </div>
      </div>

      <div>
        <label class="label" for="edit-device-firmware">Firmware version</label>
        <input class="input max-w-sm" id="edit-device-firmware" name="firmware_version" maxlength="20" value="<?= e($modalDevice['firmware_version'] ?? '') ?>" placeholder="e.g. 1.0.0">
      </div>

      <p class="text-sm text-ink-muted" data-device-api-key>
        API key: <?= !empty($modalDevice['api_key_configured']) ? 'configured (value hidden)' : 'not configured' ?>.
        Last seen: <?= e($modalDevice['last_seen_at'] ?? 'Never') ?>.
      </p>

      <div class="flex justify-end gap-2">
        <button type="button" class="btn btn-secondary" data-device-modal-close>Cancel</button>
        <button class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</dialog>

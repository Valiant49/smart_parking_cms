<?php
$newDevice = $createDevice ?? [
    'device_name' => '',
    'device_type' => 'controller',
    'location' => '',
    'ip_address' => '',
    'firmware_version' => '',
    'status' => 'offline',
];
?>
<dialog id="device-create-dialog" data-open="<?= $createError !== null ? 'true' : 'false' ?>" class="fixed inset-0 m-0 h-screen max-h-none w-screen max-w-none border-0 bg-transparent p-4 backdrop:bg-slate-950/50">
  <div class="mx-auto mt-6 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-card bg-surface p-6 shadow-xl">
    <h2 class="mb-5 text-xl font-semibold">Add Device</h2>

    <?php if ($createError !== null): ?>
      <div class="card border-danger text-danger mb-4" role="alert"><?= e($createError) ?></div>
    <?php endif; ?>

    <form id="device-create-form" action="/devices/store" method="post" class="space-y-4">
      <div>
        <label class="label" for="create-device-name">Device name</label>
        <input class="input" id="create-device-name" name="device_name" maxlength="60" value="<?= e($newDevice['device_name']) ?>" required>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="label" for="create-device-type">Device type</label>
          <select class="input" id="create-device-type" name="device_type" required>
            <?php foreach ($deviceTypes as $type): ?>
              <option value="<?= e($type) ?>" <?= $newDevice['device_type'] === $type ? 'selected' : '' ?>>
                <?= e(ucfirst(str_replace('_', ' ', $type))) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="label" for="create-device-status">Status</label>
          <select class="input" id="create-device-status" name="status" required>
            <?php foreach ($deviceStatuses as $status): ?>
              <option value="<?= e($status) ?>" <?= $newDevice['status'] === $status ? 'selected' : '' ?>>
                <?= e(ucfirst($status)) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="label" for="create-device-location">Location</label>
          <input class="input" id="create-device-location" name="location" maxlength="60" value="<?= e($newDevice['location'] ?? '') ?>" placeholder="e.g. Entrance">
        </div>
        <div>
          <label class="label" for="create-device-ip-address">IP address</label>
          <input class="input" id="create-device-ip-address" name="ip_address" value="<?= e($newDevice['ip_address'] ?? '') ?>" placeholder="Optional IPv4 or IPv6">
        </div>
      </div>

      <div>
        <label class="label" for="create-device-firmware">Firmware version</label>
        <input class="input max-w-sm" id="create-device-firmware" name="firmware_version" maxlength="20" value="<?= e($newDevice['firmware_version'] ?? '') ?>" placeholder="e.g. 1.0.0">
      </div>

      <p class="text-sm text-ink-muted">The device will be added to the inventory. Hardware communication is not enabled yet.</p>

      <div class="flex justify-end gap-2">
        <button type="button" class="btn btn-secondary" data-device-modal-close>Cancel</button>
        <button class="btn btn-primary">Add Device</button>
      </div>
    </form>
  </div>
</dialog>

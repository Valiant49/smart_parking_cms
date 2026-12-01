<?php
$statusClass = [
    'online' => 'badge badge-success',
    'offline' => 'badge badge-neutral',
    'faulty' => 'badge badge-danger',
    'maintenance' => 'badge badge-warning',
];
?>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <?php foreach ([
      'Total devices' => $summary['total'],
      'Online' => $summary['online'],
      'Offline' => $summary['offline'],
      'Needs attention' => $summary['attention'],
  ] as $label => $count): ?>
    <div class="card">
      <p class="text-sm text-ink-muted"><?= e($label) ?></p>
      <p class="text-3xl font-semibold"><?= (int) $count ?></p>
    </div>
  <?php endforeach; ?>
</div>

<?php if (!empty($provisionedKey)): ?>
  <section class="card mb-6 border border-amber-300" role="status">
    <h2 class="font-semibold">Device key created for <?= e($provisionedKey['device_name']) ?></h2>
    <p class="text-sm text-ink-muted mt-1">Copy this key into the ESP32 firmware now. It is shown only once; rotating it revokes the previous key.</p>
    <code class="block break-all rounded bg-slate-100 p-3 mt-3 select-all"><?= e($provisionedKey['key']) ?></code>
  </section>
<?php endif; ?>

<div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
  <form action="/devices" method="get" class="flex items-center gap-2 flex-wrap">
    <input class="input w-64" name="q" value="<?= e($filters['q']) ?>" placeholder="Search name or location">
    <select class="input w-auto" name="type">
      <option value="">All types</option>
      <?php foreach ($deviceTypes as $type): ?>
        <option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $type)) ?></option>
      <?php endforeach; ?>
    </select>
    <select class="input w-auto" name="status">
      <option value="">All statuses</option>
      <?php foreach (['online', 'offline', 'faulty', 'maintenance'] as $status): ?>
        <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-secondary">Filter</button>
  </form>
  <a href="/devices/create" class="btn btn-primary" data-device-create>+ Add Device</a>
</div>

<div class="card p-0 overflow-x-auto">
  <table class="data-table">
    <thead>
      <tr>
        <th>Device</th><th>Type</th><th>Location</th><th>IP address</th>
        <th>Firmware</th><th>Status</th><th>Last seen</th><th>API key</th><th class="text-right">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($devices)): ?>
        <tr><td colspan="9" class="text-center text-ink-muted py-8">No devices match these filters.</td></tr>
      <?php endif; ?>
      <?php foreach ($devices as $device): ?>
        <tr>
          <td class="font-medium"><?= e($device['device_name']) ?></td>
          <td><?= e(str_replace('_', ' ', $device['device_type'])) ?></td>
          <td><?= e($device['location'] ?? '-') ?></td>
          <td><?= e($device['ip_address'] ?? '-') ?></td>
          <td><?= e($device['firmware_version'] ?? '-') ?></td>
          <td><span class="<?= $statusClass[$device['status']] ?? 'badge badge-neutral' ?>"><?= e($device['status']) ?></span></td>
          <td><?= e($device['last_seen_at'] ?? 'Never') ?></td>
          <td>
            <span class="<?= $device['api_key_configured'] ? 'badge badge-success' : 'badge badge-warning' ?>">
              <?= $device['api_key_configured'] ? 'Configured' : 'Not set' ?>
            </span>
          </td>
          <td class="text-right">
            <a href="/devices/edit/<?= (int) $device['device_id'] ?>"
               class="btn btn-secondary"
               data-device-edit
               data-device-id="<?= (int) $device['device_id'] ?>"
               data-device-name="<?= e($device['device_name']) ?>"
               data-device-type="<?= e($device['device_type']) ?>"
               data-device-location="<?= e($device['location'] ?? '') ?>"
               data-device-ip-address="<?= e($device['ip_address'] ?? '') ?>"
               data-device-firmware-version="<?= e($device['firmware_version'] ?? '') ?>"
               data-device-status="<?= e($device['status']) ?>"
               data-device-api-key-configured="<?= !empty($device['api_key_configured']) ? '1' : '0' ?>"
               data-device-last-seen="<?= e($device['last_seen_at'] ?? 'Never') ?>">Edit</a>
            <form method="post" action="/devices/provision-key/<?= (int) $device['device_id'] ?>"
                  class="inline" data-key-provision>
              <button type="submit" class="btn btn-secondary">
                <?= !empty($device['api_key_configured']) ? 'Rotate key' : 'Set up API key' ?>
              </button>
            </form>
            <button type="button" class="btn btn-danger" data-archive-trigger
                    data-archive-url="/devices/delete/<?= (int) $device['device_id'] ?>"
                    data-archive-name="<?= e($device['device_name']) ?>">Archive</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/create-modal.php'; ?>
<?php require __DIR__ . '/edit-modal.php'; ?>
<?php require __DIR__ . '/../shared/archive-modal.php'; ?>

<p class="text-sm text-ink-muted mt-4">
  Device status, IP, firmware, and last-seen values update when devices send authenticated API requests.
</p>
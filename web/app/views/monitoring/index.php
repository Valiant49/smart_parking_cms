<p class="mb-4 text-sm text-ink-muted">
  Current device and slot states recorded in the database. Live updates require the device heartbeat and sensor integration.
</p>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
  <section class="card p-0 overflow-x-auto">
    <div class="border-b border-line px-5 py-4">
      <h2 class="font-semibold">Devices</h2>
    </div>
    <table class="data-table">
      <thead><tr><th>Device</th><th>Type</th><th>Status</th><th>Last seen</th></tr></thead>
      <tbody>
        <?php if (!$devices): ?>
          <tr><td colspan="4" class="py-8 text-center text-ink-muted">No active devices found.</td></tr>
        <?php endif; ?>
        <?php foreach ($devices as $device): ?>
          <?php
          $deviceStatusClass = [
              'online' => 'badge badge-success',
              'offline' => 'badge badge-neutral',
              'faulty' => 'badge badge-danger',
              'maintenance' => 'badge badge-warning',
          ][$device['status']] ?? 'badge badge-neutral';
          ?>
          <tr>
            <td class="font-medium"><?= e($device['device_name']) ?></td>
            <td><?= e(str_replace('_', ' ', $device['device_type'])) ?></td>
            <td><span class="<?= e($deviceStatusClass) ?>"><?= e(ucfirst($device['status'])) ?></span></td>
            <td><?= e($device['last_seen_at'] ?? 'Never') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <section class="card p-0 overflow-x-auto">
    <div class="border-b border-line px-5 py-4">
      <h2 class="font-semibold">Parking slots</h2>
    </div>
    <table class="data-table">
      <thead><tr><th>Slot</th><th>Sensor</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (!$slots): ?>
          <tr><td colspan="3" class="py-8 text-center text-ink-muted">No active parking slots found.</td></tr>
        <?php endif; ?>
        <?php foreach ($slots as $slot): ?>
          <?php
          $slotStatusClass = [
              'available' => 'badge badge-success',
              'occupied' => 'badge badge-danger',
              'reserved' => 'badge badge-warning',
              'maintenance' => 'badge badge-neutral',
          ][$slot['status']] ?? 'badge badge-neutral';
          ?>
          <tr>
            <td class="font-medium"><?= e($slot['slot_number']) ?></td>
            <td><?= e($slot['sensor_name'] ?? 'Unassigned') ?></td>
            <td><span class="<?= e($slotStatusClass) ?>"><?= e(ucfirst($slot['status'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</div>

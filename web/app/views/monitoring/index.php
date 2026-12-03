<p class="mb-4 text-sm text-ink-muted">
  Device and slot states refresh automatically every five seconds. Hardware updates require configured device keys and firmware.
</p>

<section class="card mb-6">
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="font-semibold">Live parking layout</h2>
      <p class="mt-1 text-sm text-ink-muted">Live availability by physical parking slot.</p>
    </div>
    <p id="monitoring-live-status" class="text-xs text-ink-muted" role="status" aria-live="polite">Connecting to live status…</p>
  </div>
  <div id="monitoring-slot-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6" aria-live="polite">
    <?php if (!$slots): ?>
      <p class="col-span-full py-6 text-center text-sm text-ink-muted">No active parking slots found.</p>
    <?php endif; ?>
    <?php foreach ($slots as $slot): ?>
      <?php
      $slotClass = [
          'available' => 'monitor-slot-available',
          'occupied' => 'monitor-slot-occupied',
          'reserved' => 'monitor-slot-reserved',
          'maintenance' => 'monitor-slot-maintenance',
      ][$slot['status']] ?? 'monitor-slot-maintenance';
      ?>
      <article class="monitor-slot <?= e($slotClass) ?>"
               data-monitor-slot="<?= (int) $slot['slot_id'] ?>"
               data-status="<?= e($slot['status']) ?>">
        <div class="flex items-start justify-between gap-2">
          <span class="monitor-slot-number"><?= e($slot['slot_number']) ?></span>
          <span class="monitor-slot-indicator" aria-hidden="true"></span>
        </div>
        <p class="mt-3 text-xs font-semibold" data-monitor-slot-status><?= e(ucfirst($slot['status'])) ?></p>
        <p class="mt-1 truncate text-[10px] opacity-70" data-monitor-slot-sensor><?= e($slot['sensor_name'] ?? 'Sensor unassigned') ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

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
          <tr data-monitor-device="<?= (int) $device['device_id'] ?>">
            <td class="font-medium"><?= e($device['device_name']) ?></td>
            <td><?= e(str_replace('_', ' ', $device['device_type'])) ?></td>
            <td><span class="<?= e($deviceStatusClass) ?>" data-monitor-device-status><?= e(ucfirst($device['status'])) ?></span></td>
            <td data-monitor-device-last-seen><?= e($device['last_seen_at'] ?? 'Never') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <section class="card p-0 overflow-x-auto">
    <div class="border-b border-line px-5 py-4">
      <h2 class="font-semibold">Parking slots</h2>
    </div>

    <script src="/assets/js/monitoring.js" defer></script>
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

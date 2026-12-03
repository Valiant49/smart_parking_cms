(function () {
  const statusLine = document.getElementById('monitoring-live-status');
  const slotGrid = document.getElementById('monitoring-slot-grid');
  if (!(statusLine instanceof HTMLElement) || !(slotGrid instanceof HTMLElement)) return;

  const slotClasses = {
    available: 'monitor-slot-available',
    occupied: 'monitor-slot-occupied',
    reserved: 'monitor-slot-reserved',
    maintenance: 'monitor-slot-maintenance',
  };
  const badgeClasses = {
    online: 'badge badge-success',
    offline: 'badge badge-neutral',
    faulty: 'badge badge-danger',
    maintenance: 'badge badge-warning',
  };

  async function refreshMonitoring() {
    if (document.hidden) return;

    try {
      const response = await fetch('/monitoring/status', {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
      });
      if (!response.ok) throw new Error('Status request failed (HTTP ' + response.status + ').');

      const snapshot = await response.json();
      if (snapshot.ok !== true || !Array.isArray(snapshot.slots) || !Array.isArray(snapshot.devices)) {
        throw new Error('The server returned an invalid status response.');
      }

      snapshot.slots.forEach(function (slot) {
        const card = Array.from(slotGrid.querySelectorAll('[data-monitor-slot]'))
          .find(function (node) { return node.dataset.monitorSlot === String(slot.slot_id); });
        if (!card) return;

        const status = card.querySelector('[data-monitor-slot-status]');
        const sensor = card.querySelector('[data-monitor-slot-sensor]');
        card.className = 'monitor-slot ' + (slotClasses[slot.status] || slotClasses.maintenance);
        card.dataset.status = slot.status;
        if (status) status.textContent = slot.status.charAt(0).toUpperCase() + slot.status.slice(1);
        if (sensor) sensor.textContent = slot.sensor_name || 'Sensor unassigned';
      });

      snapshot.devices.forEach(function (device) {
        const row = Array.from(document.querySelectorAll('[data-monitor-device]'))
          .find(function (node) { return node.dataset.monitorDevice === String(device.device_id); });
        if (!row) return;

        const status = row.querySelector('[data-monitor-device-status]');
        const lastSeen = row.querySelector('[data-monitor-device-last-seen]');
        if (status) {
          status.className = badgeClasses[device.status] || badgeClasses.offline;
          status.textContent = device.status.charAt(0).toUpperCase() + device.status.slice(1);
        }
        if (lastSeen) lastSeen.textContent = device.last_seen_at || 'Never';
      });

      const updatedAt = new Date(snapshot.updated_at);
      statusLine.textContent = 'Live · Updated ' + updatedAt.toLocaleTimeString();
    } catch (error) {
      statusLine.textContent = 'Live updates paused: ' + error.message;
    }
  }

  refreshMonitoring();
  window.setInterval(refreshMonitoring, 5000);
  document.addEventListener('visibilitychange', refreshMonitoring);
})();

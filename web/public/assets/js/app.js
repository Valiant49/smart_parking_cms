document.addEventListener('click', function (event) {
  const target = event.target;
  if (!(target instanceof Element)) return;

  const editLink = target.closest('[data-device-edit]');
  const createLink = target.closest('[data-device-create]');
  const userEditLink = target.closest('[data-user-edit]');
  const userCreateLink = target.closest('[data-user-create]');
  const archiveButton = target.closest('[data-archive-trigger]');
  const keyProvisionForm = target.closest('[data-key-provision]');
  const cardStatusForm = target.closest('[data-card-status-form]');
  const dialog = document.getElementById('device-edit-dialog');
  const form = document.getElementById('device-edit-form');
  const createDialog = document.getElementById('device-create-dialog');
  const createForm = document.getElementById('device-create-form');
  const userEditDialog = document.getElementById('user-edit-dialog');
  const userEditForm = document.getElementById('user-edit-form');
  const userCreateDialog = document.getElementById('user-create-dialog');
  const userCreateForm = document.getElementById('user-create-form');

  if (keyProvisionForm instanceof HTMLFormElement &&
      !window.confirm('Create a new device key? Any existing key for this device will stop working.')) {
    event.preventDefault();
    return;
  }

  if (cardStatusForm instanceof HTMLFormElement) {
    const status = cardStatusForm.dataset.cardStatus === 'lost' ? 'lost' : 'blocked';
    const uid = cardStatusForm.dataset.cardUid || 'this card';
    if (!window.confirm('Mark ' + uid + ' as ' + status + '? It will be denied at the gate.')) {
      event.preventDefault();
      return;
    }
  }

  if (editLink && dialog instanceof HTMLDialogElement && form instanceof HTMLFormElement) {
    if (typeof dialog.showModal !== 'function') return;

    event.preventDefault();
    form.action = '/devices/update/' + encodeURIComponent(editLink.dataset.deviceId);
    document.getElementById('edit-device-name').value = editLink.dataset.deviceName || '';
    document.getElementById('edit-device-type').value = editLink.dataset.deviceType || '';
    document.getElementById('edit-device-status').value = editLink.dataset.deviceStatus || '';
    document.getElementById('edit-device-location').value = editLink.dataset.deviceLocation || '';
    document.getElementById('edit-device-ip-address').value = editLink.dataset.deviceIpAddress || '';
    document.getElementById('edit-device-firmware').value = editLink.dataset.deviceFirmwareVersion || '';

    const apiKeyMessage = dialog.querySelector('[data-device-api-key]');
    if (apiKeyMessage) {
      apiKeyMessage.textContent = 'API key: ' +
        (editLink.dataset.deviceApiKeyConfigured === '1' ? 'configured (value hidden)' : 'not configured') +
        '. Last seen: ' + (editLink.dataset.deviceLastSeen || 'Never') + '.';
    }

    dialog.showModal();
    document.getElementById('edit-device-name').focus();
    return;
  }

  if (userEditLink && userEditDialog instanceof HTMLDialogElement && userEditForm instanceof HTMLFormElement) {
    if (typeof userEditDialog.showModal !== 'function') return;

    event.preventDefault();
    userEditForm.action = '/users/update/' + encodeURIComponent(userEditLink.dataset.userId);
    document.getElementById('edit-user-full_name').value = userEditLink.dataset.userFullName || '';
    document.getElementById('edit-user-username').value = userEditLink.dataset.userUsername || '';
    document.getElementById('edit-user-email').value = userEditLink.dataset.userEmail || '';
    document.getElementById('edit-user-role').value = userEditLink.dataset.userRole || 'staff';
    document.getElementById('edit-user-status').value = userEditLink.dataset.userStatus || 'active';
    document.getElementById('edit-user-password').value = '';
    userEditDialog.showModal();
    document.getElementById('edit-user-full_name').focus();
    return;
  }

  if (userCreateLink && userCreateDialog instanceof HTMLDialogElement && userCreateForm instanceof HTMLFormElement) {
    if (typeof userCreateDialog.showModal !== 'function') return;

    event.preventDefault();
    userCreateForm.reset();
    userCreateForm.action = '/users/store';
    document.getElementById('create-user-role').value = 'staff';
    document.getElementById('create-user-status').value = 'active';
    userCreateDialog.showModal();
    document.getElementById('create-user-full_name').focus();
    return;
  }

  if (createLink && createDialog instanceof HTMLDialogElement && createForm instanceof HTMLFormElement) {
    if (typeof createDialog.showModal !== 'function') return;

    event.preventDefault();
    createForm.reset();
    createForm.action = '/devices/store';
    document.getElementById('create-device-type').value = 'controller';
    document.getElementById('create-device-status').value = 'offline';
    createDialog.showModal();
    document.getElementById('create-device-name').focus();
    return;
  }

  const archiveDialog = document.getElementById('archive-dialog');
  const archiveForm = document.getElementById('archive-form');
  if (archiveButton && archiveDialog instanceof HTMLDialogElement && archiveForm instanceof HTMLFormElement) {
    if (typeof archiveDialog.showModal !== 'function') return;

    event.preventDefault();
    archiveForm.action = archiveButton.dataset.archiveUrl || '';
    const record = archiveDialog.querySelector('[data-archive-record]');
    if (record) record.textContent = archiveButton.dataset.archiveName || 'this record';
    archiveDialog.showModal();
    return;
  }

  if (target.closest('[data-device-modal-close]')) {
    if (dialog instanceof HTMLDialogElement) dialog.close();
    if (createDialog instanceof HTMLDialogElement) createDialog.close();
  }

  if (target.closest('[data-user-modal-close]')) {
    if (userEditDialog instanceof HTMLDialogElement) userEditDialog.close();
    if (userCreateDialog instanceof HTMLDialogElement) userCreateDialog.close();
  }

  if (target.closest('[data-archive-cancel]') && archiveDialog instanceof HTMLDialogElement) {
    archiveDialog.close();
  }

  if (target === dialog && dialog instanceof HTMLDialogElement) {
    dialog.close();
  }

  if (target === userEditDialog && userEditDialog instanceof HTMLDialogElement) {
    userEditDialog.close();
  }

  if (target === userCreateDialog && userCreateDialog instanceof HTMLDialogElement) {
    userCreateDialog.close();
  }

  if (target === archiveDialog && archiveDialog instanceof HTMLDialogElement) {
    archiveDialog.close();
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const esp32Statuses = document.querySelectorAll('[data-esp32-status]');
  const esp32Label = document.querySelector('[data-esp32-label]');

  async function refreshEsp32Status() {
    if (!esp32Statuses.length || document.hidden) return;

    try {
      const response = await fetch('/monitoring/status', {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
      });
      if (!response.ok) throw new Error('ESP32 status request failed.');

      const snapshot = await response.json();
      if (snapshot.ok !== true || !Array.isArray(snapshot.devices)) {
        throw new Error('Invalid ESP32 status response.');
      }

      const connected = snapshot.devices.some(function (device) {
        return (device.device_type === 'controller' || device.device_type === 'rfid_reader') &&
          device.status === 'online';
      });

      esp32Statuses.forEach(function (status) {
        status.classList.toggle('is-offline', !connected);
      });
      if (esp32Label) {
        esp32Label.textContent = connected ? 'ESP32 Connected' : 'ESP32 Disconnected';
      }
    } catch (error) {
      esp32Statuses.forEach(function (status) {
        status.classList.add('is-offline');
      });
      if (esp32Label) esp32Label.textContent = 'ESP32 Disconnected';
    }
  }

  refreshEsp32Status();
  window.setInterval(refreshEsp32Status, 5000);
  document.addEventListener('visibilitychange', refreshEsp32Status);

  const dialog = document.getElementById('device-edit-dialog');
  if (dialog instanceof HTMLDialogElement &&
      dialog.dataset.open === 'true' &&
      typeof dialog.showModal === 'function') {
    dialog.showModal();
    document.getElementById('edit-device-name').focus();
  }

  const createDialog = document.getElementById('device-create-dialog');
  if (createDialog instanceof HTMLDialogElement &&
      createDialog.dataset.open === 'true' &&
      typeof createDialog.showModal === 'function') {
    createDialog.showModal();
    document.getElementById('create-device-name').focus();
  }

  const userEditDialog = document.getElementById('user-edit-dialog');
  if (userEditDialog instanceof HTMLDialogElement &&
      userEditDialog.dataset.open === 'true' &&
      typeof userEditDialog.showModal === 'function') {
    userEditDialog.showModal();
    document.getElementById('edit-user-full_name').focus();
  }

  const userCreateDialog = document.getElementById('user-create-dialog');
  if (userCreateDialog instanceof HTMLDialogElement &&
      userCreateDialog.dataset.open === 'true' &&
      typeof userCreateDialog.showModal === 'function') {
    userCreateDialog.showModal();
    document.getElementById('create-user-full_name').focus();
  }
});
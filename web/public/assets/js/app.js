document.addEventListener('click', function (event) {
  const target = event.target;
  if (!(target instanceof Element)) return;

  const editLink = target.closest('[data-device-edit]');
  const createLink = target.closest('[data-device-create]');
  const archiveButton = target.closest('[data-archive-trigger]');
  const dialog = document.getElementById('device-edit-dialog');
  const form = document.getElementById('device-edit-form');
  const createDialog = document.getElementById('device-create-dialog');
  const createForm = document.getElementById('device-create-form');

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

  if (target.closest('[data-archive-cancel]') && archiveDialog instanceof HTMLDialogElement) {
    archiveDialog.close();
  }

  if (target === dialog && dialog instanceof HTMLDialogElement) {
    dialog.close();
  }

  if (target === archiveDialog && archiveDialog instanceof HTMLDialogElement) {
    archiveDialog.close();
  }
});

document.addEventListener('DOMContentLoaded', function () {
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
});
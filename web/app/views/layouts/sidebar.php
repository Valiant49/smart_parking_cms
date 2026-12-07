<?php
$nav = [
    ['label' => 'Dashboard',       'href' => '/dashboard',    'group' => 'Workspace'],
    ['label' => 'Monitoring',      'href' => '/monitoring',   'group' => 'Workspace'],
    ['label' => 'Vehicles',        'href' => '/vehicles',     'group' => 'Parking'],
    ['label' => 'RFID Cards',      'href' => '/rfid-cards',   'group' => 'Parking'],
    ['label' => 'Slots',           'href' => '/slots',        'group' => 'Parking'],
    ['label' => 'Entry/Exit Logs', 'href' => '/logs',         'group' => 'Insights'],
    ['label' => 'Records',         'href' => '/records',      'group' => 'Insights'],
    ['label' => 'Reports',         'href' => '/reports',      'group' => 'Insights'],
    ['label' => 'Devices',         'href' => '/devices',      'group' => 'System'],
    ['label' => 'Notifications',   'href' => '/notifications','group' => 'System'],
    ['label' => 'Users',           'href' => '/users',        'group' => 'System'],
];

$path    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$current = '/' . explode('/', $path)[0];     // "/vehicles/edit/5" -> "/vehicles"
$currentUser = Auth::user();
$lastGroup = null;

require_once __DIR__ . '/../../models/DeviceApi.php';
$deviceApi = new DeviceApi();
$deviceApi->markStaleDevicesOffline();
$esp32Connected = $deviceApi->esp32Connected();
?>
<aside class="app-sidebar">
  <a class="app-brand" href="/dashboard">
    <span class="app-brand-mark">
      <img src="/assets/images/parkwise-logo.jpg" alt="Parkwise">
    </span>
    <span class="app-brand-copy">
      <strong>Parkwise</strong>
      <small>CONTROL CENTER</small>
    </span>
    <span class="app-brand-status<?= $esp32Connected ? '' : ' is-offline' ?>"
          data-esp32-status
          aria-label="<?= $esp32Connected ? 'ESP32 connected' : 'ESP32 disconnected' ?>"
          title="<?= $esp32Connected ? 'ESP32 connected' : 'ESP32 disconnected' ?>"></span>
  </a>
  <div class="app-nav-label">NAVIGATION</div>
  <nav class="app-nav" aria-label="Main navigation">
    <?php foreach ($nav as $item): ?>
      <?php if ($item['href'] === '/users' && (!$currentUser || $currentUser['role'] !== 'admin')) continue; ?>
      <?php if ($lastGroup !== $item['group']): ?>
        <p class="app-nav-group"><?= e($item['group']) ?></p>
        <?php $lastGroup = $item['group']; ?>
      <?php endif; ?>
      <a href="<?= e($item['href']) ?>"
         class="app-nav-link <?= $current === $item['href'] ? 'is-active' : '' ?>"
         <?= $current === $item['href'] ? 'aria-current="page"' : '' ?>>
        <span class="app-nav-mark" aria-hidden="true"><?= e(strtoupper(substr($item['label'], 0, 1))) ?></span>
        <span><?= e($item['label']) ?></span>
        <?php if ($current === $item['href']): ?><span class="app-nav-indicator" aria-hidden="true"></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="app-sidebar-footer">
    <span class="app-sidebar-footer-dot<?= $esp32Connected ? '' : ' is-offline' ?>"
          data-esp32-status aria-hidden="true"></span>
    <span data-esp32-label><?= $esp32Connected ? 'ESP32 Connected' : 'ESP32 Disconnected' ?></span>
  </div>
</aside>
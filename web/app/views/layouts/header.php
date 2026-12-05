<?php
$title = $title ?? 'Smart Parking';
$bare  = $bare  ?? false;
$currentUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Smart Parking</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="app-body">

<?php if ($bare): ?>
<main class="login-page">
<?php else: ?>
<div class="app-shell">
  <?php require __DIR__ . '/sidebar.php'; ?>

  <div class="app-workspace">
    <header class="app-header">
      <div class="app-page-heading">
        <p class="app-eyebrow">SMART PARKING <span aria-hidden="true">/</span> OPERATIONS</p>
        <h1><?= e($title) ?></h1>
      </div>
      <?php if ($currentUser): ?>
        <div class="app-account">
        <a href="/notifications" class="btn btn-secondary relative" aria-label="Notifications">
          Notifications
          <?php if (!empty($unreadNotificationCount)): ?>
            <span class="badge badge-danger" aria-label="<?= (int) $unreadNotificationCount ?> unread">
              <?= (int) $unreadNotificationCount > 99 ? '99+' : (int) $unreadNotificationCount ?>
            </span>
          <?php endif; ?>
        </a>
          <div class="app-avatar" aria-hidden="true"><?= e(strtoupper(substr((string) $currentUser['name'], 0, 1))) ?></div>
          <div class="app-account-copy">
            <span class="app-account-name"><?= e($currentUser['name']) ?></span>
            <span class="app-role"><?= e(ucfirst($currentUser['role'])) ?></span>
          </div>
          <form action="/logout" method="post">
            <button class="btn btn-secondary app-logout">Log out</button>
          </form>
        </div>
      <?php endif; ?>
    </header>

    <main class="app-main">
      <div class="app-content">
<?php endif; ?>
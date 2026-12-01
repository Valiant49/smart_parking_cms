<?php
$user = $editUser ?? [
    'user_id' => 0,
    'full_name' => '',
    'username' => '',
    'email' => '',
    'password' => '',
    'role' => 'staff',
    'status' => 'active',
];
$error = $editError;
$modal = true;
$idPrefix = 'edit-user-';
$formId = 'user-edit-form';
?>
<dialog id="user-edit-dialog"
        data-open="<?= $editError !== null ? 'true' : 'false' ?>"
        class="fixed inset-0 m-0 h-screen max-h-none w-screen max-w-none border-0 bg-transparent p-4 backdrop:bg-slate-950/50">
  <div class="mx-auto mt-6 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-card bg-surface p-6 shadow-xl">
    <h2 class="mb-5 text-xl font-semibold">Edit User</h2>
    <?php require __DIR__ . '/form.php'; ?>
  </div>
</dialog>

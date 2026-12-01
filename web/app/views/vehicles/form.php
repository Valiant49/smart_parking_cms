<?php
$isEdit = isset($vehicle['vehicle_id']);
$action = $isEdit ? '/vehicles/update/' . (int) $vehicle['vehicle_id'] : '/vehicles/store';
?>
<?php if ($error !== null): ?><div class="card border-danger text-danger mb-4" role="alert"><?= e($error) ?></div><?php endif; ?>
<form action="<?= e($action) ?>" method="post" class="card max-w-2xl space-y-4">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div><label class="label" for="plate_number">Plate number</label><input class="input" id="plate_number" name="plate_number" maxlength="20" value="<?= e($vehicle['plate_number']) ?>" required></div>
    <div><label class="label" for="owner_name">Owner name</label><input class="input" id="owner_name" name="owner_name" maxlength="100" value="<?= e($vehicle['owner_name']) ?>" required></div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div><label class="label" for="vehicle_type">Type</label><select class="input" id="vehicle_type" name="vehicle_type"><?php foreach ($types as $type): ?><option value="<?= e($type) ?>" <?= $vehicle['vehicle_type'] === $type ? 'selected' : '' ?>><?= e(ucfirst($type)) ?></option><?php endforeach; ?></select></div>
    <div><label class="label" for="brand">Brand</label><input class="input" id="brand" name="brand" maxlength="50" value="<?= e($vehicle['brand'] ?? '') ?>"></div>
    <div><label class="label" for="model">Model</label><input class="input" id="model" name="model" maxlength="50" value="<?= e($vehicle['model'] ?? '') ?>"></div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div><label class="label" for="color">Color</label><input class="input" id="color" name="color" maxlength="30" value="<?= e($vehicle['color'] ?? '') ?>"></div>
    <div><label class="label" for="owner_contact">Contact</label><input class="input" id="owner_contact" name="owner_contact" maxlength="30" value="<?= e($vehicle['owner_contact'] ?? '') ?>"></div>
    <div><label class="label" for="status">Status</label><select class="input" id="status" name="status"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>" <?= $vehicle['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="flex gap-2"><button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Vehicle' ?></button><a href="/vehicles" class="btn btn-secondary">Cancel</a></div>
</form>

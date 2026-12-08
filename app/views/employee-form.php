<?php
$values = $employee ?? [];
?>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card card-body form-card">
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Full name *</label><input class="form-control" name="name" required value="<?= e((string)($values['name'] ?? $_POST['name'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label">Email *</label><input class="form-control" type="email" name="email" required value="<?= e((string)($values['email'] ?? $_POST['email'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e((string)($values['phone'] ?? $_POST['phone'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label">Position *</label><input class="form-control" name="position" required value="<?= e((string)($values['position'] ?? $_POST['position'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label">Salary *</label><input class="form-control" type="number" min="0" step="0.01" name="salary" required value="<?= e((string)($values['salary'] ?? $_POST['salary'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label">Department *</label><select class="form-select" name="department_id" required><option value="">Select department</option><?php foreach ($departments as $department): ?><option value="<?= (int)$department['id'] ?>" <?= (string)($values['department_id'] ?? $_POST['department_id'] ?? '') === (string)$department['id'] ? 'selected' : '' ?>><?= e($department['name']) ?></option><?php endforeach; ?></select></div>
<div class="d-flex gap-2"><button class="btn btn-primary">Save employee</button><a class="btn btn-outline-secondary" href="<?= PUBLIC_URL ?>/employees/index.php">Cancel</a></div>
</form>

<?php ?>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card card-body form-card">
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Department name *</label><input class="form-control" name="name" required value="<?= e((string)($department['name'] ?? $_POST['name'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4"><?= e((string)($department['description'] ?? $_POST['description'] ?? '')) ?></textarea></div>
<div class="d-flex gap-2"><button class="btn btn-primary">Save department</button><a class="btn btn-outline-secondary" href="<?= PUBLIC_URL ?>/departments/index.php">Cancel</a></div>
</form>

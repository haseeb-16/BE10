<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_login();
$departments = (new Department($pdo))->all();
$pageTitle = 'Departments';
require BASE_PATH . '/app/views/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">Departments</h1><?php if (is_admin()): ?><a class="btn btn-primary" href="<?= PUBLIC_URL ?>/departments/create.php">Add department</a><?php endif; ?></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Name</th><th>Description</th><?php if (is_admin()): ?><th>Actions</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($departments as $department): ?><tr><td><?= e($department['name']) ?></td><td><?= e($department['description']) ?></td><?php if (is_admin()): ?><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= PUBLIC_URL ?>/departments/edit.php?id=<?= (int)$department['id'] ?>">Edit</a><form method="post" action="<?= PUBLIC_URL ?>/departments/delete.php" class="d-inline" onsubmit="return confirm('Delete this department? It must have no employees.')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$department['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td><?php endif; ?></tr><?php endforeach; ?>
<?php if (!$departments): ?><tr><td colspan="<?= is_admin() ? 3 : 2 ?>" class="text-center text-muted">No departments found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

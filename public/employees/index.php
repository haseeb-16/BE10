<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_login();

$model = new Employee($pdo);
$departmentModel = new Department($pdo);
$search = trim((string)($_GET['search'] ?? ''));
$departmentId = max(0, (int)($_GET['department_id'] ?? 0));
$perPage = 5;
$total = $model->countFiltered($search, $departmentId);
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$employees = $model->paginate($search, $departmentId, $perPage, ($page - 1) * $perPage);
$departments = $departmentModel->all();
$pageTitle = 'Employees';
require BASE_PATH . '/app/views/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">Employees</h1><?php if (is_admin()): ?><a class="btn btn-primary" href="<?= PUBLIC_URL ?>/employees/create.php">Add employee</a><?php endif; ?></div>
<form class="row g-2 mb-3" method="get">
<div class="col-md-5"><input class="form-control" name="search" placeholder="Search name, email, position" value="<?= e($search) ?>"></div>
<div class="col-md-4"><select class="form-select" name="department_id"><option value="0">All departments</option><?php foreach ($departments as $department): ?><option value="<?= (int)$department['id'] ?>" <?= $departmentId === (int)$department['id'] ? 'selected' : '' ?>><?= e($department['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-outline-primary">Search / Filter</button><a class="btn btn-outline-secondary" href="<?= PUBLIC_URL ?>/employees/index.php">Reset</a></div>
</form>
<div class="table-responsive"><table class="table table-striped table-hover align-middle"><thead><tr><th>Name</th><th>Email</th><th>Position</th><th>Department</th><th>Salary</th><?php if (is_admin()): ?><th>Actions</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($employees as $employee): ?><tr>
<td><?= e($employee['name']) ?></td><td><?= e($employee['email']) ?></td><td><?= e($employee['position']) ?></td><td><?= e($employee['department_name'] ?? 'Unassigned') ?></td><td><?= number_format((float)$employee['salary'], 2) ?></td>
<?php if (is_admin()): ?><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= PUBLIC_URL ?>/employees/edit.php?id=<?= (int)$employee['id'] ?>">Edit</a>
<form method="post" action="<?= PUBLIC_URL ?>/employees/delete.php" class="d-inline" onsubmit="return confirm('Delete this employee?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$employee['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td><?php endif; ?>
</tr><?php endforeach; ?>
<?php if (!$employees): ?><tr><td colspan="<?= is_admin() ? 6 : 5 ?>" class="text-center text-muted py-4">No employees found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php if ($totalPages > 1): ?><nav><ul class="pagination"><?php for ($i=1; $i <= $totalPages; $i++): ?><li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= http_build_query(['search'=>$search,'department_id'=>$departmentId,'page'=>$i]) ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav><?php endif; ?>
<p class="text-muted small">Showing <?= count($employees) ?> of <?= $total ?> employee(s).</p>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

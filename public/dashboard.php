<?php
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_login();
$employeeCount = (new Employee($pdo))->countAll();
$departmentCount = (new Department($pdo))->countAll();
$userCount = (new User($pdo))->countAll();
$pageTitle = 'Dashboard';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-4">Dashboard</h1>
<div class="row g-3">
<?php foreach ([['Employees', $employeeCount, 'employees/index.php'], ['Departments', $departmentCount, 'departments/index.php'], ['Users', $userCount, '#']] as [$label, $count, $url]): ?>
<div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted"><?= e($label) ?></div><div class="display-6 fw-semibold"><?= (int)$count ?></div><?php if ($url !== '#'): ?><a href="<?= PUBLIC_URL ?>/<?= e($url) ?>">View <?= e(strtolower($label)) ?></a><?php endif; ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="mt-4"><p>You are logged in as <strong><?= e(current_user()['name']) ?></strong>.</p><p>Your role: <span class="badge text-bg-primary"><?= e(current_user()['role']) ?></span></p></div>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

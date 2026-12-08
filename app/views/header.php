<?php
$pageTitle = $pageTitle ?? 'Employee Management';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= PUBLIC_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= PUBLIC_URL ?>/dashboard.php">Employee Management</a>
    <div class="d-flex align-items-center gap-3">
      <?php if ($user): ?>
        <a class="nav-link text-white" href="<?= PUBLIC_URL ?>/employees/index.php">Employees</a>
        <a class="nav-link text-white" href="<?= PUBLIC_URL ?>/departments/index.php">Departments</a>
        <span class="text-light small"><?= e($user['name']) ?> (<?= e($user['role']) ?>)</span>
        <form method="post" action="<?= PUBLIC_URL ?>/logout.php" class="m-0"><?= csrf_field() ?><button class="btn btn-outline-light btn-sm">Logout</button></form>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm" href="<?= PUBLIC_URL ?>/login.php">Login</a>
        <a class="btn btn-primary btn-sm" href="<?= PUBLIC_URL ?>/register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>

<?php
require_once dirname(__DIR__) . '/config/bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ((new AuthController($pdo))->login((string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''))) {
        flash('success', 'Welcome back!');
        redirect('dashboard.php');
    }
    $error = 'Incorrect email or password.';
}
$pageTitle = 'Login';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-3">Log in</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="card card-body form-card">
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary">Log in</button>
<p class="mt-3 mb-0">No account? <a href="<?= PUBLIC_URL ?>/register.php">Register</a></p>
</form>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

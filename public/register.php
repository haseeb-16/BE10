<?php
require_once dirname(__DIR__) . '/config/bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = (new AuthController($pdo))->register($_POST);
    if (!$errors) {
        flash('success', 'Registration successful. Please log in.');
        redirect('login.php');
    }
}
$pageTitle = 'Register';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-3">Create an account</h1>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card card-body form-card">
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Password (minimum 8 characters)</label><input class="form-control" type="password" name="password" required minlength="8"></div>
<button class="btn btn-primary">Register</button>
<p class="mt-3 mb-0">Already registered? <a href="<?= PUBLIC_URL ?>/login.php">Log in</a></p>
</form>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

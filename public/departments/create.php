<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_admin();
$controller = new DepartmentController($pdo);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = $controller->validate($_POST);
    if (!$errors) {
        (new Department($pdo))->create(trim($_POST['name']), trim((string)($_POST['description'] ?? '')));
        flash('success', 'Department created.');
        redirect('departments/index.php');
    }
}
$pageTitle = 'Add department';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-3">Add department</h1>
<?php require BASE_PATH . '/app/views/department-form.php'; ?>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

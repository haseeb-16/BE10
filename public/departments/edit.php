<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$model = new Department($pdo);
$department = $id ? $model->find($id) : null;
if (!$department) { http_response_code(404); exit('Department not found.'); }
$controller = new DepartmentController($pdo);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = $controller->validate($_POST);
    if (!$errors) {
        $model->update((int)$id, trim($_POST['name']), trim((string)($_POST['description'] ?? '')));
        flash('success', 'Department updated.');
        redirect('departments/index.php');
    }
    $department = array_merge($department, $_POST);
}
$pageTitle = 'Edit department';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-3">Edit department</h1>
<?php require BASE_PATH . '/app/views/department-form.php'; ?>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

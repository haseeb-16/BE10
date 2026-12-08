<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_admin();
$departmentModel = new Department($pdo);
$departments = $departmentModel->all();
$controller = new EmployeeController($pdo);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = $controller->validate($_POST);
    if (!$errors) {
        $controllerModel = new Employee($pdo);
        $controllerModel->create($controller->payload($_POST));
        flash('success', 'Employee created successfully.');
        redirect('employees/index.php');
    }
}
$pageTitle = 'Add employee';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-3">Add employee</h1>
<?php require BASE_PATH . '/app/views/employee-form.php'; ?>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

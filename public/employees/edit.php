<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$employeeModel = new Employee($pdo);
$employee = $id ? $employeeModel->find($id) : null;
if (!$employee) { http_response_code(404); exit('Employee not found.'); }
$departments = (new Department($pdo))->all();
$controller = new EmployeeController($pdo);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $errors = $controller->validate($_POST);
    if (!$errors) {
        $employeeModel->update((int)$id, $controller->payload($_POST));
        flash('success', 'Employee updated successfully.');
        redirect('employees/index.php');
    }
    $employee = array_merge($employee, $_POST);
}
$pageTitle = 'Edit employee';
require BASE_PATH . '/app/views/header.php';
?>
<h1 class="h3 mb-3">Edit employee</h1>
<?php require BASE_PATH . '/app/views/employee-form.php'; ?>
<?php require BASE_PATH . '/app/views/footer.php'; ?>

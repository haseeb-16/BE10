<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_admin();
require_post();
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    (new Employee($pdo))->delete($id);
    flash('success', 'Employee deleted.');
}
redirect('employees/index.php');

<?php
require_once dirname(__DIR__, 2) . '/config/bootstrap.php';
require_admin();
require_post();
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    if ((new Department($pdo))->delete($id)) flash('success', 'Department deleted.');
    else flash('error', 'Cannot delete a department while employees are assigned to it.');
}
redirect('departments/index.php');

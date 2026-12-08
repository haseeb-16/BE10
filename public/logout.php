<?php
require_once dirname(__DIR__) . '/config/bootstrap.php';
require_post();
verify_csrf();
(new AuthController($pdo))->logout();
header('Location: ' . PUBLIC_URL . '/login.php');
exit;

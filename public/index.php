<?php
require_once dirname(__DIR__) . '/config/bootstrap.php';
if (is_logged_in()) redirect('dashboard.php');
redirect('login.php');

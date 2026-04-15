<?php
define('BASEPATH', dirname(__DIR__));
require_once BASEPATH . '/config.php';
require_once BASEPATH . '/includes/auth.php';

$_SESSION = [];
session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
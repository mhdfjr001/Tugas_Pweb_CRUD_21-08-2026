<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

logActivity('LOGOUT', 'User logout dari sistem');

session_destroy();
header('Location: login.php');
exit();
?>
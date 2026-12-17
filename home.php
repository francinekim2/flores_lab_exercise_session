<?php
session_start();
$users = require 'users.php';

$username = $_SESSION['username'] ?? '';
if (!isset($users[$username], $_SESSION['role'])) {
    header('Location: index.php');
    exit;
}

$pages = [
    'admin' => 'admin.php',
    'Francine Flores' => 'home3.php',
    'Jerome Taylo' => 'home2.php',
];

header('Location: ' . ($pages[$username] ?? 'index.php'));
exit;
?>

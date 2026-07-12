<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$adminId = $_SESSION['user_id'];
$pdo->prepare("UPDATE notifications SET is_read = 1 WHERE admin_id = ? AND is_read = 0")->execute([$adminId]);

echo json_encode(['success' => true]);

<?php
$configPath = __DIR__ . '/config/config.php';
if (file_exists($configPath)) {
    require_once $configPath;
} else {
    require_once '../config/config.php';
}

if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$redirect = isset($_GET['redirect']) ? preg_replace('/[^a-zA-Z0-9._\/\-=]/', '', $_GET['redirect']) : 'dashboard.php';

if ($id > 0) {
    if ($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND admin_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
    }
}

header('Location: ' . $redirect);
exit;

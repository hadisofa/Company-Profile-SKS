<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Database Configuration
$host = 'localhost';
$dbname = 'sks_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Session start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Base URL
define('BASE_URL', 'http://localhost/sks_company_profile');

// Notification helper
function markAsViewed($pdo, $type, $user_id = null, $admin_id = null, $extraWhere = '') {
    if (!in_array($type, ['orders', 'testimonials', 'contacts', 'payments'])) {
        return;
    }
    $tableMap = [
        'orders' => 'orders',
        'testimonials' => 'testimonials',
        'contacts' => 'contacts',
        'payments' => 'orders'
    ];
    $table = $tableMap[$type];
    $sql = "UPDATE $table SET is_viewed = 1 WHERE is_viewed = 0";
    if ($type === 'payments') {
        $sql .= " AND status IN ('awaiting_payment', 'paid')";
    }
    if ($user_id) {
        $sql .= " AND user_id = ?";
    } elseif ($admin_id) {
        $sql .= " AND 1=0";
    }
    if ($extraWhere) {
        $sql .= " AND $extraWhere";
    }
    $stmt = $pdo->prepare($sql);
    if ($user_id) {
        $stmt->execute([$user_id]);
    } else {
        $stmt->execute();
    }
}

function createNotification($pdo, $type, $title, $message, $user_id = null, $admin_id = null, $related_id = null) {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, admin_id, type, title, message, related_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $admin_id, $type, $title, $message, $related_id]);
}

function getUnreadNotifications($pdo, $role, $id) {
    if ($role === 'admin') {
        return $pdo->query("SELECT * FROM notifications WHERE admin_id = $id AND is_read = 0 ORDER BY created_at DESC")->fetchAll();
    } else {
        return $pdo->query("SELECT * FROM notifications WHERE user_id = $id AND is_read = 0 ORDER BY created_at DESC")->fetchAll();
    }
}

function markNotificationAsRead($pdo, $id, $role, $userId) {
    if ($role === 'admin') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND admin_id = ?");
        $stmt->execute([$id, $userId]);
    } else {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
    }
}
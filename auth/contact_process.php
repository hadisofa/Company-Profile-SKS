<?php
require_once '../config/config.php';

if (isset($_POST['name'], $_POST['email'], $_POST['message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $contactId = $pdo->lastInsertId();
        $stmtAdmins = $pdo->query("SELECT id FROM admins");
        $admins = $stmtAdmins->fetchAll();
        foreach ($admins as $admin) {
            createNotification($pdo, 'contact_received', 'Pesan Contact Baru', "Pesan dari $name", null, $admin['id'], $contactId);
        }
        $_SESSION['message'] = "Message sent successfully!";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Failed to send message.";
    }
}

header('Location: ../index.php#contact');
exit;
?>
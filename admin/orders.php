<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['status']) && isset($_GET['id'])) {
    $allowedStatuses = ['awaiting_payment', 'paid', 'processing', 'completed', 'cancelled'];
    $status = $_GET['status'];
    if (in_array($status, $allowedStatuses)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $_GET['id']]);
        $orderId = $_GET['id'];
        $stmtOrder = $pdo->prepare("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
        $stmtOrder->execute([$orderId]);
        $order = $stmtOrder->fetch();
        if ($order) {
            if ($status === 'paid') {
                createNotification($pdo, 'payment_verified', 'Pembayaran Diverifikasi', "Pembayaran pesanan #$orderId telah diverifikasi.", $order['user_id']);
            } elseif ($status === 'processing') {
                createNotification($pdo, 'payment_verified', 'Pesanan Sedang Dikerjakan', "Pesanan #$orderId kamu sedang dikerjakan tim SKS.", $order['user_id'], null, $orderId);
            } elseif ($status === 'completed') {
                createNotification($pdo, 'order_completed', 'Pesanan Selesai', "Pesanan #$orderId sudah selesai! Beri testimoni ya.", $order['user_id'], null, $orderId);
            } elseif ($status === 'cancelled') {
                createNotification($pdo, 'order_cancelled', 'Pesanan Dibatalkan', "Pesanan #$orderId telah dibatalkan.", $order['user_id'], null, $orderId);
            }
        }
    }
    header('Location: orders.php');
    exit;
}

$query = "SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$stmt = $pdo->query($query);
$orders = $stmt->fetchAll();

if (!empty($orders)) {
    $ids = array_column($orders, 'id');
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $pdo->prepare("UPDATE orders SET is_viewed = 1 WHERE id IN ($in)")->execute($ids);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - SKS Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: '#6D071A',
                        'dark-burgundy': '#3A0A12',
                        'gold-accent': '#D4A373',
                        'soft-black': '#0F0F10',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-soft-black text-white min-h-screen">
    <nav class="navbar-glass fixed w-full z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="dashboard.php" class="text-xl font-bold">SKS Admin</a>
                <div class="flex gap-4">
                    <a href="users.php" class="text-gray-300 hover:text-gold-accent transition">Users</a>
                    <a href="orders.php" class="text-gray-300 hover:text-gold-accent transition">Orders</a>
                    <a href="testimonials.php" class="text-gray-300 hover:text-gold-accent transition">Testimonials</a>
                    <a href="contacts.php" class="text-gray-300 hover:text-gold-accent transition">Contacts</a>
                    <a href="services.php" class="text-gray-300 hover:text-gold-accent transition">Services</a>
                    <a href="../auth/logout.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="pt-20 container mx-auto px-4">
        <div class="mb-6">
            <a href="dashboard.php" class="text-gold-accent hover:underline">← Dashboard</a>
        </div>
        <h1 class="text-3xl font-bold mb-6">Order Management</h1>
        <div class="glass-card p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="text-left py-2">User</th>
                        <th class="text-left py-2">Title</th>
                        <th class="text-left py-2">Status</th>
                        <th class="text-left py-2">Payment</th>
                        <th class="text-left py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr class="border-b border-gray-800">
                        <td class="py-2"><?php echo htmlspecialchars($order['full_name']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($order['title']); ?></td>
                        <td class="py-2">
                            <?php if ($order['status'] == 'pending'): ?>
                                <span class="px-2 py-1 rounded text-xs bg-gray-500">Pending</span>
                            <?php elseif ($order['status'] == 'awaiting_payment'): ?>
                                <span class="px-2 py-1 rounded text-xs bg-yellow-500">Awaiting Payment</span>
                            <?php elseif ($order['status'] == 'paid'): ?>
                                <span class="px-2 py-1 rounded text-xs bg-blue-500">Paid</span>
                            <?php elseif ($order['status'] == 'processing'): ?>
                                <span class="px-2 py-1 rounded text-xs bg-yellow-500">Processing</span>
                            <?php elseif ($order['status'] == 'completed'): ?>
                                <span class="px-2 py-1 rounded text-xs bg-green-500">Completed</span>
                            <?php else: ?>
                                <span class="px-2 py-1 rounded text-xs bg-red-500">Cancelled</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2">
                            <?php if ($order['payment_proof']): ?>
                                <a href="../assets/uploads/payments/<?php echo $order['payment_proof']; ?>" target="_blank" class="text-gold-accent hover:underline">View Proof</a>
                            <?php else: ?>
                                <span class="text-gray-500">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2">
                            <div class="flex gap-2 flex-wrap">
                                <?php if ($order['status'] == 'awaiting_payment'): ?>
                                    <a href="?status=paid&id=<?php echo $order['id']; ?>" class="text-green-500 hover:underline">Verify Payment</a>
                                    <a href="?status=cancelled&id=<?php echo $order['id']; ?>" class="text-red-500 hover:underline" onclick="return confirm('Batalkan pesanan?')">Reject</a>
                                <?php elseif ($order['status'] == 'paid'): ?>
                                    <a href="?status=processing&id=<?php echo $order['id']; ?>" class="text-gold-accent hover:underline">Start Processing</a>
                                <?php elseif ($order['status'] == 'processing'): ?>
                                    <a href="?status=completed&id=<?php echo $order['id']; ?>" class="text-green-500 hover:underline">Mark Complete</a>
                                    <a href="upload_file.php?id=<?php echo $order['id']; ?>" class="text-blue-400 hover:underline">Upload File</a>
                                <?php elseif ($order['status'] == 'completed'): ?>
                                    <a href="upload_file.php?id=<?php echo $order['id']; ?>" class="text-blue-400 hover:underline">Upload File</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$user_id]);
$pending_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status IN ('awaiting_payment', 'paid') AND is_viewed = 0");
$stmt->execute([$user_id]);
$payment_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'completed'");
$stmt->execute([$user_id]);
$completed_orders = $stmt->fetchColumn();

$pending_testimonials = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'completed' AND id NOT IN (SELECT COALESCE(order_id, 0) FROM testimonials WHERE user_id = ?) AND is_viewed = 0");
$pending_testimonials->execute([$user_id, $user_id]);
$pending_testimonials = $pending_testimonials->fetchColumn();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

if (!empty($orders)) {
    $ids = array_column($orders, 'id');
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $pdo->prepare("UPDATE orders SET is_viewed = 1 WHERE id IN ($in) AND status NOT IN ('awaiting_payment', 'paid')")->execute($ids);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - SKS</title>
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
<body class="bg-soft-black text-white">
    <nav class="navbar-glass fixed w-full z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="#" class="text-xl font-bold">SKS User</a>
                <div class="flex gap-4 items-center">
                    <a href="dashboard.php" class="text-gray-300 hover:text-gold-accent transition">Dashboard</a>
                    <a href="create_order.php" class="text-gray-300 hover:text-gold-accent transition">Create Order</a>
                    <a href="payment.php" class="text-gray-300 hover:text-gold-accent transition relative">
                        Payment
                        <?php if ($payment_orders > 0): ?>
                        <span class="absolute -top-2 -right-3 w-2 h-2 bg-red-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>
                    <a href="testimoni.php" class="text-gray-300 hover:text-gold-accent transition relative">
                        Testimoni
                        <?php if ($pending_testimonials > 0): ?>
                        <span class="absolute -top-2 -right-3 w-2 h-2 bg-red-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>
                    <a href="profile.php" class="text-gray-300 hover:text-gold-accent transition">Profile</a>
                    <a href="../auth/logout.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition ml-2">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen">
        <div class="container mx-auto px-4">
            <?php if (isset($_SESSION['success_payment'])): ?>
            <div class="bg-green-500 text-white p-3 rounded mb-4"><?php echo $_SESSION['success_payment']; unset($_SESSION['success_payment']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['info_status'])): ?>
            <div class="bg-blue-500 text-white p-3 rounded mb-4"><?php echo $_SESSION['info_status']; unset($_SESSION['info_status']); ?></div>
            <?php endif; ?>
            
            <h1 class="text-3xl font-bold mb-8">User Dashboard</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-gold-accent"><?php echo $total_orders; ?></h3>
                    <p>Total Orders</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-yellow-500"><?php echo $payment_orders; ?></h3>
                    <p>Awaiting Payment</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-green-500"><?php echo $completed_orders; ?></h3>
                    <p>Completed</p>
                </div>
                <a href="testimoni.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-2xl font-bold text-gold-accent mb-2">⭐</h3>
                    <p>Give Testimonial</p>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="create_order.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">+ Create Order</h3>
                    <p class="text-gray-400">New order request</p>
                </a>
                <a href="payment.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">💳 Payment</h3>
                    <p class="text-gray-400">Upload payment proof</p>
                </a>
                <a href="profile.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">My Profile</h3>
                    <p class="text-gray-400">Update your info</p>
                </a>
            </div>

            <div class="glass-card p-6 mb-8">
                <h2 class="text-xl font-bold mb-4 text-gold-accent">My Orders</h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="text-left py-2">Title</th>
                                <th class="text-left py-2">Service</th>
                                <th class="text-left py-2">Price</th>
                                <th class="text-left py-2">Status</th>
                                <th class="text-left py-2">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr class="border-b border-gray-800 cursor-pointer hover:bg-gray-800 transition" onclick="window.location.href='order_view.php?id=<?php echo $order['id']; ?>'">
                                <td class="py-2"><?php echo htmlspecialchars($order['title']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($order['service_type'] ?? 'N/A'); ?></td>
                                <td class="py-2"><?php echo $order['price'] > 0 ? 'Rp ' . number_format($order['price'], 0, ',', '.') : 'N/A'; ?></td>
                                <td class="py-2">
                                    <?php if ($order['status'] == 'completed'): ?>
                                        <span class="px-2 py-1 rounded text-xs bg-green-500">Completed</span>
                                    <?php elseif ($order['status'] == 'processing'): ?>
                                        <span class="px-2 py-1 rounded text-xs bg-yellow-500">Processing</span>
                                    <?php elseif ($order['status'] == 'paid'): ?>
                                        <span class="px-2 py-1 rounded text-xs bg-blue-500">Paid</span>
                                    <?php elseif ($order['status'] == 'awaiting_payment'): ?>
                                        <span class="px-2 py-1 rounded text-xs bg-yellow-500">Awaiting Payment</span>
                                    <?php elseif ($order['status'] == 'cancelled'): ?>
                                        <span class="px-2 py-1 rounded text-xs bg-red-500">Cancelled</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 rounded text-xs bg-gray-500">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2"><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('notifBtn').addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('notifPopup').classList.toggle('hidden');
    });
    document.getElementById('closeNotifPopup').addEventListener('click', function() {
        document.getElementById('notifPopup').classList.add('hidden');
    });
    document.addEventListener('click', function() {
        document.getElementById('notifPopup').classList.add('hidden');
    });
    </script>
</body>
</html>

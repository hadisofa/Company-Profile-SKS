<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

// Statistics with is_viewed filter
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending' AND is_viewed=0")->fetchColumn();
$completed_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='completed'")->fetchColumn();
$unread_contacts = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status='unread' AND is_viewed=0")->fetchColumn();
$pending_testimonials = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status='pending' AND is_viewed=0")->fetchColumn();
$awaiting_payment_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='awaiting_payment' AND is_viewed=0")->fetchColumn();

// Recent orders
$stmt = $pdo->query("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10");
$recent_orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SKS</title>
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
    <!-- Navbar -->
    <nav class="navbar-glass fixed w-full z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="dashboard.php" class="text-xl font-bold">SKS Admin</a>
                <div class="flex gap-4">
                    <a href="users.php" class="text-gray-300 hover:text-gold-accent transition relative">
                        Users
                    </a>
                    <a href="orders.php" class="text-gray-300 hover:text-gold-accent transition relative">
                        Orders
                        <?php if ($pending_orders > 0 || $awaiting_payment_orders > 0): ?>
                        <span class="absolute -top-2 -right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>
                    <a href="testimonials.php" class="text-gray-300 hover:text-gold-accent transition relative">
                        Testimonials
                        <?php if ($pending_testimonials > 0): ?>
                        <span class="absolute -top-2 -right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>
                    <a href="contacts.php" class="text-gray-300 hover:text-gold-accent transition relative">
                        Contacts
                        <?php if ($unread_contacts > 0): ?>
                        <span class="absolute -top-2 -right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                        <?php endif; ?>
                    </a>
                    <a href="services.php" class="text-gray-300 hover:text-gold-accent transition">Services</a>
                    <a href="../auth/logout.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>
            
            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mb-8">
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-gold-accent"><?php echo $total_orders; ?></h3>
                    <p>Total Orders</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-gold-accent"><?php echo $total_users; ?></h3>
                    <p>Total Users</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-yellow-500"><?php echo $pending_orders; ?></h3>
                    <p>Pending Orders</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-blue-500"><?php echo $awaiting_payment_orders; ?></h3>
                    <p>Awaiting Payment</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-green-500"><?php echo $completed_orders; ?></h3>
                    <p>Completed</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <h3 class="text-3xl font-bold text-red-500"><?php echo $pending_testimonials; ?></h3>
                    <p>Pending Testimonials</p>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="glass-card p-6 mb-8">
                <h2 class="text-xl font-bold mb-4 text-gold-accent">Recent Orders</h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="text-left py-2">User</th>
                                <th class="text-left py-2">Title</th>
                                <th class="text-left py-2">Status</th>
                                <th class="text-left py-2">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                            <tr class="border-b border-gray-800">
                                <td class="py-2"><?php echo htmlspecialchars($order['full_name']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($order['title']); ?></td>
                                <td class="py-2">
                                    <span class="px-2 py-1 rounded text-xs 
                                        <?php echo $order['status'] == 'completed' ? 'bg-green-500' : ($order['status'] == 'processing' ? 'bg-yellow-500' : 'bg-gray-500'); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td class="py-2"><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <a href="users.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">User Management</h3>
                    <p class="text-gray-400">Manage registered users</p>
                </a>
                <a href="orders.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">Order Management</h3>
                    <p class="text-gray-400">View and update orders</p>
                </a>
                <a href="testimonials.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">Testimonials</h3>
                    <p class="text-gray-400">Manage testimonials</p>
                </a>
                <a href="contacts.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">Contact Messages</h3>
                    <p class="text-gray-400">View incoming messages</p>
                </a>
                <a href="services.php" class="glass-card p-6 text-center hover:bg-gray-800 transition">
                    <h3 class="text-xl font-semibold mb-2">Services</h3>
                    <p class="text-gray-400">Manage homepage services</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>

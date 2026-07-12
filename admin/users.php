<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

markAsViewed($pdo, 'users', null, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - SKS Admin</title>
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
        <h1 class="text-3xl font-bold mb-6">User Management</h1>
        <div class="glass-card p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="text-left py-2">ID</th>
                        <th class="text-left py-2">Name</th>
                        <th class="text-left py-2">Username</th>
                        <th class="text-left py-2">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr class="border-b border-gray-800">
                        <td class="py-2"><?php echo $user['id']; ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($user['username']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($user['email']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
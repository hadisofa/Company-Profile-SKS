<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

if (isset($_POST['add_service'])) {
    $icon = $_POST['icon'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $stmt = $pdo->prepare("INSERT INTO services (icon, title, description) VALUES (?, ?, ?)");
    $stmt->execute([$icon, $title, $description]);
    header('Location: services.php');
    exit;
}

if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE services SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: services.php');
    exit;
}

if (isset($_GET['delete']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header('Location: services.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM services ORDER BY created_at ASC");
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Services Management - SKS Admin</title>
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
        <h1 class="text-3xl font-bold mb-6">Services Management</h1>
        
        <!-- Add New Service Form -->
        <div class="glass-card p-6 mb-8">
            <h2 class="text-xl font-bold mb-4 text-gold-accent">Add New Service</h2>
            <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="icon" required placeholder="Icon (e.g., 📄)" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                <input type="text" name="title" required placeholder="Service Title" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                <input type="text" name="description" required placeholder="Description" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                <button type="submit" name="add_service" class="bg-maroon hover:bg-dark-burgundy text-white px-4 py-2 rounded-lg transition">Add Service</button>
            </form>
        </div>

        <!-- Services List -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold mb-4 text-gold-accent">All Services</h2>
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="text-left py-2">Icon</th>
                        <th class="text-left py-2">Title</th>
                        <th class="text-left py-2">Description</th>
                        <th class="text-left py-2">Status</th>
                        <th class="text-left py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                    <tr class="border-b border-gray-800">
                        <td class="py-2 text-2xl"><?php echo htmlspecialchars($service['icon']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($service['title']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($service['description']); ?></td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded text-xs <?php echo $service['is_active'] ? 'bg-green-500' : 'bg-red-500'; ?>">
                                <?php echo $service['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td class="py-2">
                            <div class="flex gap-2">
                                <a href="?toggle=1&id=<?php echo $service['id']; ?>" class="text-gold-accent hover:underline">
                                    <?php echo $service['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                </a>
                                <a href="?delete=1&id=<?php echo $service['id']; ?>" class="text-red-500 hover:underline" onclick="return confirm('Delete this service?')">Delete</a>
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

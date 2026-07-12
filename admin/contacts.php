<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE contacts SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['action'] == 'read' ? 'read' : ($_GET['action'] == 'replied' ? 'replied' : 'unread'), $_GET['id']]);
    header('Location: contacts.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
$contacts = $stmt->fetchAll();

if (!empty($contacts)) {
    $ids = array_column($contacts, 'id');
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $pdo->prepare("UPDATE contacts SET is_viewed = 1 WHERE id IN ($in)")->execute($ids);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact Messages - SKS Admin</title>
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
        <h1 class="text-3xl font-bold mb-6">Contact Messages</h1>
        <div class="glass-card p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="text-left py-2">Name</th>
                        <th class="text-left py-2">Email</th>
                        <th class="text-left py-2">Message</th>
                        <th class="text-left py-2">Status</th>
                        <th class="text-left py-2">Date</th>
                        <th class="text-left py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                    <tr class="border-b border-gray-800">
                        <td class="py-2"><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($contact['email']); ?></td>
                        <td class="py-2 max-w-xs truncate" title="<?php echo htmlspecialchars($contact['message']); ?>">
                            <?php echo htmlspecialchars(substr($contact['message'], 0, 50)) . '...'; ?>
                        </td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded text-xs 
                                <?php echo $contact['status'] == 'replied' ? 'bg-green-500' : ($contact['status'] == 'read' ? 'bg-yellow-500' : 'bg-gray-500'); ?>">
                                <?php echo ucfirst($contact['status']); ?>
                            </span>
                        </td>
                        <td class="py-2"><?php echo date('d M Y', strtotime($contact['created_at'])); ?></td>
                        <td class="py-2">
                            <div class="flex gap-2">
                                <a href="?action=read&id=<?php echo $contact['id']; ?>" class="text-gold-accent hover:underline">Mark Read</a>
                                <a href="?action=replied&id=<?php echo $contact['id']; ?>" class="text-green-500 hover:underline">Mark Replied</a>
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

<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}

$stmtFiles = $pdo->prepare("SELECT * FROM order_files WHERE order_id = ? ORDER BY created_at DESC");
$stmtFiles->execute([$orderId ?? $order_id]);
$files = $stmtFiles->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail - SKS</title>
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
                <a href="dashboard.php" class="text-xl font-bold">SKS User</a>
                <a href="dashboard.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="glass-card p-6 max-w-3xl mx-auto">
                <h1 class="text-2xl font-bold mb-4 text-gold-accent">Order #<?php echo $order['id']; ?></h1>
                
                <div class="space-y-2 mb-6">
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Title:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['title']); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Service:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['service_type'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Deadline:</span>
                        <span class="font-semibold"><?php echo $order['deadline'] ? date('d M Y H:i', strtotime($order['deadline'])) : 'N/A'; ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Price:</span>
                        <span class="font-semibold text-gold-accent"><?php echo $order['price'] > 0 ? 'Rp ' . number_format($order['price'], 0, ',', '.') : 'N/A'; ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Status:</span>
                        <span class="px-2 py-1 rounded text-xs 
                            <?php echo $order['status'] == 'completed' ? 'bg-green-500' : ($order['status'] == 'processing' ? 'bg-yellow-500' : ($order['status'] == 'paid' ? 'bg-blue-500' : 'bg-gray-500')); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Description:</span>
                        <span class="font-semibold text-sm"><?php echo htmlspecialchars($order['description']); ?></span>
                    </div>
                </div>

                <?php if (!empty($files)): ?>
                <h2 class="text-xl font-bold mb-4 text-gold-accent">Files from Admin</h2>
                <div class="space-y-3">
                    <?php foreach ($files as $file): 
                        $filePath = '../assets/uploads/orders/' . $file['file_path'];
                        $ext = strtolower(pathinfo($file['file_path'], PATHINFO_EXTENSION));
                        $isVideo = in_array($ext, ['mp4', 'mov', 'avi']);
                    ?>
                    <div class="bg-gray-800 p-4 rounded-lg">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold"><?php echo htmlspecialchars($file['file_path']); ?></p>
                                <?php if ($file['description']): ?>
                                <p class="text-xs text-gray-400"><?php echo htmlspecialchars($file['description']); ?></p>
                                <?php endif; ?>
                                <p class="text-xs text-gray-500"><?php echo date('d M Y H:i', strtotime($file['created_at'])); ?></p>
                            </div>
                            <a href="<?php echo $filePath; ?>" target="_blank" class="text-gold-accent hover:underline text-sm"><?php echo $isVideo ? 'Play' : 'Download'; ?></a>
                        </div>
                        <?php if ($isVideo): ?>
                        <video src="<?php echo $filePath; ?>" controls class="w-full rounded mt-2"></video>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="bg-gray-800 p-4 rounded-lg text-center text-gray-400">
                    Belum ada file yang diupload admin untuk pesanan ini.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

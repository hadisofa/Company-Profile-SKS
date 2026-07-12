<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    echo "<script>window.close();</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Proof - SKS Admin</title>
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
                <a href="orders.php" class="text-xl font-bold">SKS Admin</a>
                <a href="orders.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition">Back to Orders</a>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="glass-card p-6 max-w-3xl mx-auto">
                <h1 class="text-2xl font-bold mb-4 text-gold-accent">Payment Proof Details</h1>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Order ID:</span>
                        <span class="font-semibold">#<?php echo $order['id']; ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Customer:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['full_name']); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Email:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['email']); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Phone:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['phone']); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Service:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['service_type']); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Title:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['title']); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Total:</span>
                        <span class="font-semibold text-gold-accent text-lg">Rp <?php echo number_format($order['price'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-gray-700 pb-2">
                        <span class="text-gray-400">Status:</span>
                        <span class="px-2 py-1 rounded text-xs bg-yellow-500"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                </div>

                <h2 class="text-xl font-bold mb-4 text-gold-accent">Payment Proof</h2>
                <?php
                $filePath = '../assets/uploads/payments/' . $order['payment_proof'];
                $fileExt = strtolower(pathinfo($order['payment_proof'], PATHINFO_EXTENSION));
                
                if (file_exists($filePath)):
                    if (in_array($fileExt, ['jpg', 'jpeg', 'png'])): ?>
                        <img src="<?php echo $filePath; ?>" alt="Payment Proof" class="max-w-full rounded-lg border border-gray-700 mx-auto">
                <?php else: ?>
                        <div class="text-center p-8 bg-gray-800 rounded-lg">
                            <p class="text-gray-400 mb-4">File PDF. Klik tombol di bawah untuk download/melihat.</p>
                            <a href="<?php echo $filePath; ?>" target="_blank" class="bg-maroon hover:bg-dark-burgundy text-white px-6 py-3 rounded-lg transition">View PDF</a>
                        </div>
                <?php endif; else: ?>
                    <div class="text-center p-8 bg-gray-800 rounded-lg">
                        <p class="text-red-400">File bukti pembayaran tidak ditemukan.</p>
                    </div>
                <?php endif; ?>

                <div class="flex gap-4 mt-6">
                    <a href="?status=paid&id=<?php echo $order['id']; ?>" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg transition">✓ Verify Payment</a>
                    <a href="?status=cancelled&id=<?php echo $order['id']; ?>" onclick="return confirm('Batalkan pesanan?')" class="flex-1 bg-red-600 hover:bg-red-700 text-white text-center py-3 rounded-lg transition">✗ Reject</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

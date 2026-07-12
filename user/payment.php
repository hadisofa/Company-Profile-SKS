<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status IN ('pending', 'awaiting_payment')");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();
    
    if ($order && isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == 0) {
        $uploadDir = '../assets/uploads/payments/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['payment_proof']['name']);
        $targetPath = $uploadDir . $fileName;
        
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if (in_array($fileExt, $allowed)) {
if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetPath)) {
    $stmt = $pdo->prepare("UPDATE orders SET payment_proof = ?, status = 'awaiting_payment', is_viewed = 1 WHERE id = ?");
    $stmt->execute([$fileName, $order_id]);
    $_SESSION['success_payment'] = "Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.";
    header('Location: dashboard.php');
    exit;
            } else {
                $error = "Gagal upload file.";
            }
        } else {
            $error = "Format file tidak didukung. Gunakan JPG, PNG, atau PDF.";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? AND status IN ('pending', 'awaiting_payment') ORDER BY created_at DESC");
$stmt->execute([$user_id]);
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
    <title>Upload Payment - SKS</title>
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
                <a href="../auth/logout.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition">Logout</a>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="mb-6">
                <a href="dashboard.php" class="text-gold-accent hover:underline">← Dashboard</a>
            </div>
            <h1 class="text-3xl font-bold mb-8">Upload Bukti Pembayaran</h1>
            
            <?php if (isset($error)): ?>
            <div class="bg-red-500 text-white p-3 rounded mb-4 max-w-2xl mx-auto"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
            <div class="bg-green-500 text-white p-3 rounded mb-4 max-w-2xl mx-auto"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (empty($orders)): ?>
            <div class="glass-card p-8 max-w-2xl mx-auto text-center">
                <p class="text-gray-400">Tidak ada pesanan yang menunggu pembayaran.</p>
            </div>
            <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="glass-card p-6 mb-6 max-w-2xl mx-auto">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gold-accent"><?php echo htmlspecialchars($order['title']); ?></h3>
                        <p class="text-gray-400 text-sm"><?php echo htmlspecialchars($order['service_type']); ?></p>
                        <p class="text-gray-400 text-sm">Deadline: <?php echo date('d M Y H:i', strtotime($order['deadline'])); ?></p>
                        <p class="text-gold-accent font-semibold mt-2">Total: Rp <?php echo number_format($order['price'], 0, ',', '.'); ?></p>
                    </div>
                    <span class="px-3 py-1 rounded text-xs bg-yellow-500">Menunggu Pembayaran</span>
                </div>
                
                <form method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <div>
                        <label class="block mb-2 text-gold-accent font-semibold">Upload Bukti Pembayaran</label>
                        <p class="text-xs text-gray-400 mb-2">Transfer ke: BCA 1234567890 a.n. SKS Official</p>
                        <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                    </div>
                    <button type="submit" class="w-full bg-maroon hover:bg-dark-burgundy text-white py-3 rounded-lg font-semibold transition">Upload Bukti Pembayaran</button>
                </form>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

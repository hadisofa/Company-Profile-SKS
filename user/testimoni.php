<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $rating = intval($_POST['rating']);
    $comment = $_POST['comment'];
    
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'completed'");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        $error = "Pesanan tidak valid atau belum selesai.";
    } elseif ($rating < 1 || $rating > 5) {
        $error = "Rating harus antara 1-5 bintang.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO testimonials (user_id, order_id, name, comment, rating) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $order_id, $_SESSION['username'], $comment, $rating]);
        $stmtAdmins = $pdo->query("SELECT id FROM admins");
        $admins = $stmtAdmins->fetchAll();
        foreach ($admins as $admin) {
            createNotification($pdo, 'testimonial_received', 'Testimoni Baru', "Testimoni baru dari user #$user_id untuk order #$order_id", null, $admin['id'], $order_id);
        }
        $success = "Testimoni berhasil dikirim! Terima kasih.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? AND status = 'completed' AND id NOT IN (SELECT COALESCE(order_id, 0) FROM testimonials WHERE user_id = ?) ORDER BY created_at DESC");
$stmt->execute([$user_id, $user_id]);
$completedOrders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Give Testimonial - SKS</title>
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
            <h1 class="text-3xl font-bold mb-8">Berikan Testimoni</h1>
            
            <?php if (isset($error)): ?>
            <div class="bg-red-500 text-white p-3 rounded mb-4"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
            <div class="bg-green-500 text-white p-3 rounded mb-4"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (empty($completedOrders)): ?>
            <div class="glass-card p-8 max-w-2xl mx-auto text-center">
                <p class="text-gray-400">Belum ada pesanan yang selesai yang bisa diberi testimoni.</p>
            </div>
            <?php else: ?>
            <?php foreach ($completedOrders as $order): ?>
            <div class="glass-card p-6 mb-6 max-w-2xl mx-auto">
                <h3 class="text-xl font-bold text-gold-accent mb-2"><?php echo htmlspecialchars($order['title']); ?></h3>
                <p class="text-gray-400 text-sm mb-4"><?php echo htmlspecialchars($order['service_type']); ?> - Selesai pada <?php echo date('d M Y', strtotime($order['created_at'])); ?></p>
                
                <form method="POST" action="">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <div class="mb-4">
                        <label class="block mb-2 text-gold-accent font-semibold">Rating</label>
                        <div class="flex gap-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <label class="cursor-pointer text-3xl">
                                <input type="radio" name="rating" value="<?php echo $i; ?>" class="hidden" <?php echo $i == 5 ? 'checked' : ''; ?>>
                                <span class="rating-star text-gray-600 hover:text-yellow-400 transition" data-value="<?php echo $i; ?>">★</span>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 text-gold-accent font-semibold">Komentar</label>
                        <textarea name="comment" rows="4" required placeholder="Ceritakan pengalamanmu..." class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-maroon hover:bg-dark-burgundy text-white py-3 rounded-lg font-semibold transition">Kirim Testimoni</button>
                </form>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    document.querySelectorAll('.rating-star').forEach(star => {
        star.addEventListener('click', function() {
            const value = parseInt(this.dataset.value);
            const container = this.closest('.flex');
            container.querySelectorAll('.rating-star').forEach((s, index) => {
                if (index < value) {
                    s.classList.remove('text-gray-600');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-600');
                }
            });
            container.querySelector('input[type="radio"]').value = value;
        });
    });
    </script>
</body>
</html>

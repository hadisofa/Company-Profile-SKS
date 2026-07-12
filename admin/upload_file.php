<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = '';

$pdo->prepare("UPDATE orders SET is_viewed = 1 WHERE id = ?")->execute([$orderId]);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $orderId = intval($_POST['order_id']);
    if (isset($_FILES['order_file']) && $_FILES['order_file']['error'] == 0) {
        $uploadDir = '../assets/uploads/orders/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['order_file']['name']);
        $targetPath = $uploadDir . $fileName;
        
        $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'zip', 'rar', 'mp4', 'mov', 'avi'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if (in_array($fileExt, $allowed)) {
            if (move_uploaded_file($_FILES['order_file']['tmp_name'], $targetPath)) {
                $stmt = $pdo->prepare("INSERT INTO order_files (order_id, file_path, description) VALUES (?, ?, ?)");
                $description = $_POST['description'] ?? '';
                $stmt->execute([$orderId, $fileName, $description]);
                $message = "File berhasil diupload!";
                header('Location: orders.php');
                exit;
            } else {
                $message = "Gagal upload file.";
            }
        } else {
            $message = "Format file tidak didukung.";
        }
    }
}

$stmt = $pdo->prepare("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    echo "<script>window.close();</script>";
    exit;
}

$stmtFiles = $pdo->prepare("SELECT * FROM order_files WHERE order_id = ? ORDER BY created_at DESC");
$stmtFiles->execute([$orderId]);
$files = $stmtFiles->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Order File - SKS Admin</title>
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
                <a href="orders.php" class="bg-maroon px-4 py-2 rounded hover:bg-dark-burgundy transition">Back</a>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="glass-card p-6 max-w-3xl mx-auto">
                <h1 class="text-2xl font-bold mb-4 text-gold-accent">Upload File untuk Order #<?php echo $order['id']; ?></h1>
                
                <div class="bg-gray-800 p-4 rounded-lg mb-6">
                    <p class="text-sm"><strong>Customer:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
                    <p class="text-sm"><strong>Title:</strong> <?php echo htmlspecialchars($order['title']); ?></p>
                    <p class="text-sm"><strong>Status:</strong> 
                        <span class="px-2 py-1 rounded text-xs 
                            <?php echo $order['status'] == 'completed' ? 'bg-green-500' : ($order['status'] == 'processing' ? 'bg-yellow-500' : 'bg-gray-500'); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </p>
                </div>

                <?php if ($message): ?>
                <div class="bg-blue-500 text-white p-3 rounded mb-4"><?php echo $message; ?></div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data" class="space-y-4 mb-8">
                    <input type="hidden" name="order_id" value="<?php echo $orderId; ?>">
                    <div>
                        <label class="block mb-2 text-gold-accent font-semibold">Upload File</label>
                        <input type="file" name="order_file" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF, DOC, DOCX, ZIP, RAR, MP4, MOV, AVI (Max 10MB)</p>
                    </div>
                    <div>
                        <label class="block mb-2 text-gold-accent font-semibold">Deskripsi (opsional)</label>
                        <textarea name="description" rows="2" placeholder="Catatan untuk file ini..." class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-maroon hover:bg-dark-burgundy text-white py-3 rounded-lg font-semibold transition">Upload File</button>
                </form>

                <?php if (!empty($files)): ?>
                <h3 class="text-xl font-bold mb-4 text-gold-accent">File yang Sudah Diupload</h3>
                <div class="space-y-3">
                    <?php foreach ($files as $file): 
                        $ext = strtolower(pathinfo($file['file_path'], PATHINFO_EXTENSION));
                        $isVideo = in_array($ext, ['mp4', 'mov', 'avi']);
                    ?>
                    <div class="bg-gray-800 p-4 rounded-lg flex justify-between items-center">
                        <div>
                            <p class="font-semibold"><?php echo htmlspecialchars($file['file_path']); ?></p>
                            <?php if ($file['description']): ?>
                            <p class="text-xs text-gray-400"><?php echo htmlspecialchars($file['description']); ?></p>
                            <?php endif; ?>
                            <p class="text-xs text-gray-500"><?php echo date('d M Y H:i', strtotime($file['created_at'])); ?></p>
                        </div>
                        <div class="flex gap-3 items-center">
                            <a href="../assets/uploads/orders/<?php echo urlencode($file['file_path']); ?>" target="_blank" class="text-gold-accent hover:underline text-sm"><?php echo $isVideo ? 'Play' : 'Download'; ?></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

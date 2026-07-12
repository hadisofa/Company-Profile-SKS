<?php
require_once '../config/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $service_type = $_POST['service_type'];
    $deadline = $_POST['deadline'];
    $price = $_POST['price'] ?? 0;
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, title, description, service_type, deadline, price, status) VALUES (?, ?, ?, ?, ?, ?, 'awaiting_payment')");
    
    if ($stmt->execute([$user_id, $title, $description, $service_type, $deadline, $price])) {
        $orderId = $pdo->lastInsertId();
        $stmtAdmin = $pdo->query("SELECT id FROM admins");
        $admins = $stmtAdmin->fetchAll();
        foreach ($admins as $admin) {
            createNotification($pdo, 'order_created', 'Pesanan Baru Masuk', "Pesanan baru: $title", null, $admin['id'], $orderId);
        }
        header('Location: payment.php');
        exit;
    } else {
        $error = "Failed to create order. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order - SKS</title>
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
            <h1 class="text-3xl font-bold mb-8">Create New Order</h1>
            
            <div class="glass-card p-8 max-w-2xl mx-auto">
                <?php if (isset($error)): ?>
                <div class="bg-red-500 text-white p-3 rounded mb-4"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-6">
                        <label class="block mb-2 text-gold-accent font-semibold">Service Type</label>
                        <select name="service_type" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent" id="serviceSelect" onchange="updatePriceEstimate()">
                            <option value="">-- Select Service --</option>
                            <option value="Papers / Essays" data-price-min="50000" data-price-max="200000">Papers / Essays</option>
                            <option value="PowerPoint Presentations" data-price-min="75000" data-price-max="250000">PowerPoint Presentations</option>
                            <option value="Coding / Programming" data-price-min="100000" data-price-max="500000">Coding / Programming</option>
                            <option value="UI/UX Design" data-price-min="100000" data-price-max="400000">UI/UX Design</option>
                            <option value="Video Editing" data-price-min="125000" data-price-max="600000">Video Editing</option>
                            <option value="Graphic Design" data-price-min="50000" data-price-max="300000">Graphic Design</option>
                            <option value="Lab Reports" data-price-min="50000" data-price-max="150000">Lab Reports</option>
                            <option value="School Assignments" data-price-min="25000" data-price-max="100000">School Assignments</option>
                            <option value="College Assignments" data-price-min="75000" data-price-max="300000">College Assignments</option>
                        </select>
                        <input type="hidden" name="price" id="priceInput" value="">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block mb-2 text-gold-accent font-semibold">Order Title</label>
                        <input type="text" name="title" required placeholder="e.g., Essay about Climate Change" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block mb-2 text-gold-accent font-semibold">Description</label>
                        <textarea name="description" rows="6" required placeholder="Describe your assignment requirements, topic, length, etc." class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent"></textarea>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block mb-2 text-gold-accent font-semibold">Deadline</label>
                        <input type="datetime-local" name="deadline" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                    </div>

                    <div id="priceEstimate" class="mb-6 hidden">
                        <label class="block mb-2 text-gold-accent font-semibold">Estimasi Harga</label>
                        <div class="bg-gray-800 border border-gray-700 rounded-lg p-4">
                            <p id="priceDisplay" class="text-lg font-bold text-gold-accent"></p>
                            <p class="text-xs text-gray-400 mt-1">*Harga bisa berubah sesuai kompleksitas tugas</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-maroon hover:bg-dark-burgundy text-white py-3 rounded-lg font-semibold transition">Submit Order</button>
                </form>
                
                <div class="mt-6 text-center">
                    <a href="dashboard.php" class="text-gray-400 hover:text-gold-accent transition">← Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        const serviceSelect = document.getElementById('serviceSelect');
        const priceEstimate = document.getElementById('priceEstimate');
        const priceDisplay = document.getElementById('priceDisplay');
        const priceInput = document.getElementById('priceInput');

        function formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        window.updatePriceEstimate = function() {
            const selected = serviceSelect.options[serviceSelect.selectedIndex];
            const priceMin = selected.dataset.priceMin;
            const priceMax = selected.dataset.priceMax;
            
            if (priceMin && priceMax) {
                priceEstimate.classList.remove('hidden');
                priceDisplay.textContent = formatRupiah(priceMin) + ' - ' + formatRupiah(priceMax);
                priceInput.value = priceMin;
            } else {
                priceEstimate.classList.add('hidden');
                priceInput.value = '';
            }
        };

        const urlParams = new URLSearchParams(window.location.search);
        const chatService = urlParams.get('service');
        if (chatService) {
            serviceSelect.value = chatService;
            updatePriceEstimate();
        }
    })();
    </script>
</body>
</html>

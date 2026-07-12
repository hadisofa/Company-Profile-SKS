<?php
require_once 'config/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $username, $email, $password, $phone]);
        $success = "Registration successful! Please login.";
    } catch(PDOException $e) {
        $error = "Registration failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SKS</title>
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
</head>
<body class="bg-soft-black text-white min-h-screen flex items-center justify-center">
    <div class="glass-card p-8 w-full max-w-md">
        <h2 class="text-3xl font-bold font-poppins text-center mb-6 text-gold-accent">SKS Register</h2>
        
        <?php if (isset($error)): ?>
        <div class="bg-red-500 text-white p-3 rounded mb-4"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
        <div class="bg-green-500 text-white p-3 rounded mb-4"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block mb-2">Full Name</label>
                <input type="text" name="full_name" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
            </div>
            <div class="mb-4">
                <label class="block mb-2">Username</label>
                <input type="text" name="username" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
            </div>
            <div class="mb-4">
                <label class="block mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
            </div>
            <div class="mb-4">
                <label class="block mb-2">Phone</label>
                <input type="text" name="phone" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
            </div>
            <div class="mb-6">
                <label class="block mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
            </div>
            <button type="submit" class="w-full bg-maroon hover:bg-dark-burgundy text-white py-3 rounded-lg font-semibold transition">Register</button>
        </form>
        <p class="text-center mt-4 text-gray-400">
            Already have an account? <a href="login.php" class="text-gold-accent hover:underline">Login</a>
        </p>
    </div>
</body>
</html>
<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKS - Sistem Kebut Semalam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/ai-chatbot.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: '#6D071A',
                        'dark-burgundy': '#3A0A12',
                        'gold-accent': '#D4A373',
                        'soft-black': '#0F0F10',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-soft-black text-white font-inter">
    <!-- Loading Screen -->
    <div id="loading-screen" class="loading-screen">
        <div class="spinner"></div>
    </div>

    <!-- Navbar -->
    <nav id="navbar" class="navbar-glass fixed w-full z-50 transition-all duration-300">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="#" class="text-2xl font-bold font-poppins">
                    <span class="text-white">SKS</span> 
                    <span class="text-gold-accent">- Sistem Kebut Semalam</span>
                </a>
                
                <!-- Desktop Menu + Login -->
                <div class="hidden md:flex items-center space-x-6">
                    <div class="flex space-x-6">
                        <a href="#home" class="hover:text-gold-accent transition">Home</a>
                        <a href="#about" class="hover:text-gold-accent transition">About</a>
                        <a href="#services" class="hover:text-gold-accent transition">Services</a>
                        <a href="#how-to-order" class="hover:text-gold-accent transition">How to Order</a>
                        <a href="#testimonials" class="hover:text-gold-accent transition">Testimonials</a>
                        <a href="#team" class="hover:text-gold-accent transition">Team</a>
                        <a href="#contact" class="hover:text-gold-accent transition">Contact</a>
                    </div>
                    <a href="login.php" class="bg-maroon hover:bg-dark-burgundy text-white px-5 py-2 rounded-full transition font-semibold">Login</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button onclick="toggleMenu()" class="md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-2">
                <a href="#home" class="block py-2 hover:text-gold-accent transition">Home</a>
                <a href="#about" class="block py-2 hover:text-gold-accent transition">About</a>
                <a href="#services" class="block py-2 hover:text-gold-accent transition">Services</a>
                <a href="#how-to-order" class="block py-2 hover:text-gold-accent transition">How to Order</a>
                <a href="#testimonials" class="block py-2 hover:text-gold-accent transition">Testimonials</a>
                <a href="#team" class="block py-2 hover:text-gold-accent transition">Team</a>
                <a href="#contact" class="block py-2 hover:text-gold-accent transition">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center gradient-bg pt-20">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div class="animate-on-scroll">
                    <h1 class="text-4xl md:text-6xl font-bold font-poppins mb-6">
                        Deadline Tomorrow?<br>
                        <span class="text-gold-accent">SKS Has the Solution.</span>
                    </h1>
                    <p class="text-lg md:text-xl text-gray-300 mb-8">
                        Professional assistance for school assignments, college tasks, programming, design, reports, and more.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="login.php" class="bg-maroon hover:bg-dark-burgundy text-white px-8 py-3 rounded-full font-semibold transition transform hover:scale-105 text-center">
                            login
                        </a>
                        <a href="#contact" class="border border-gold-accent text-gold-accent hover:bg-gold-accent hover:text-black px-8 py-3 rounded-full font-semibold transition transform hover:scale-105 text-center">
                            Free Consultation
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex justify-end w-full animate-on-scroll">
                    <img src="assets/img/admin/default.png" alt="Student Illustration" class="w-full max-w-md mx-auto rounded-2xl shadow-lg" style="mask-image: linear-gradient(to right, transparent 0%, black 40%);-webkit-mask-image: linear-gradient(to right, transparent 0%, black 40%);">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-dark-burgundy">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">About Us</h2>
                <div class="w-24 h-1 bg-gold-accent mx-auto"></div>
            </div>
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-on-scroll">
                    <p class="text-lg text-gray-300 mb-6">
                        SKS — Sistem Kebut Semalam is a professional academic assistance service that helps students complete various educational tasks quickly, securely, and reliably.
                    </p>
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gold-accent mb-2">Our Vision</h3>
                            <p class="text-gray-400">To become the leading platform for academic assistance that empowers students to achieve their educational goals.</p>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gold-accent mb-2">Our Mission</h3>
                            <p class="text-gray-400">Providing high-quality, affordable academic support with integrity and professionalism to help students succeed.</p>
                        </div>
                    </div>
                </div>
                <div class="animate-on-scroll">
                    <div class="glass-card p-8">
                        <h3 class="text-2xl font-bold mb-4 text-gold-accent">Why Choose SKS?</h3>
                        <ul class="space-y-3">
                            <li class="flex items-center"><span class="text-gold-accent mr-2">✓</span> Professional and experienced team</li>
                            <li class="flex items-center"><span class="text-gold-accent mr-2">✓</span> 100% original work</li>
                            <li class="flex items-center"><span class="text-gold-accent mr-2">✓</span> On-time delivery guarantee</li>
                            <li class="flex items-center"><span class="text-gold-accent mr-2">✓</span> Affordable pricing for students</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">Our Services</h2>
                <p class="text-gray-400">Professional academic assistance for all your educational needs</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $stmt = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY created_at ASC");
                $services = $stmt->fetchAll();
                foreach ($services as $service): ?>
                <div class="glass-card p-6 text-center animate-on-scroll animate-scale">
                    <div class="text-4xl mb-4"><?php echo htmlspecialchars($service['icon']); ?></div>
                    <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p class="text-gray-400 text-sm mb-3"><?php echo htmlspecialchars($service['description']); ?></p>
                    <span class="inline-block bg-gold-accent text-black px-3 py-1 rounded-full text-xs font-semibold">Fast Response</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-20 bg-dark-burgundy">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">Why Choose Us</h2>
                <p class="text-gray-400">The advantages of using our service</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $advantages = [
                    ['icon' => '⏱ ', 'title' => '24/7 Fast Response', 'desc' => 'We respond to every order within minutes.'],
                    ['icon' => '⚡', 'title' => 'Fast Completion', 'desc' => 'Quick turnaround without compromising quality.'],
                    ['icon' => '🔄', 'title' => 'Free Revisions', 'desc' => 'Revise your order until you are satisfied.'],
                    ['icon' => '💰', 'title' => 'Student-Friendly Pricing', 'desc' => 'Affordable prices designed for student budgets.'],
                    ['icon' => '🔒', 'title' => 'Secure Privacy', 'desc' => 'Your data and orders are kept confidential.'],
                    ['icon' => '👨', 'title' => 'Professional Service', 'desc' => 'Experts in their respective fields.']
                ];
                foreach ($advantages as $adv): ?>
                <div class="glass-card p-6 text-center animate-on-scroll">
                    <div class="text-3xl mb-3"><?php echo $adv['icon']; ?></div>
                    <h3 class="text-lg font-semibold mb-2"><?php echo $adv['title']; ?></h3>
                    <p class="text-gray-400 text-sm"><?php echo $adv['desc']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How to Order Section -->
    <section id="how-to-order" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">How to Order</h2>
                <p class="text-gray-400">Simple 4-step process to get your work done</p>
            </div>
            <div class="relative">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <?php
                    $steps = [
                        ['num' => '01', 'title' => 'Send Your Assignment', 'desc' => 'Tell us about your assignment via WhatsApp or website.'],
                        ['num' => '02', 'title' => 'Price Consultation', 'desc' => 'We will provide a price estimate based on your needs.'],
                        ['num' => '03', 'title' => 'Work in Progress', 'desc' => 'Our team works on your assignment with regular updates.'],
                        ['num' => '04', 'title' => 'File Delivery', 'desc' => 'Receive your completed work within the deadline.']
                    ];
                    foreach ($steps as $index => $step): ?>
                    <div class="glass-card p-6 text-center animate-on-scroll">
                        <div class="text-4xl font-bold text-gold-accent mb-3"><?php echo $step['num']; ?></div>
                        <h3 class="text-lg font-semibold mb-2"><?php echo $step['title']; ?></h3>
                        <p class="text-gray-400 text-sm"><?php echo $step['desc']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 bg-dark-burgundy">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">What Students Say</h2>
                <p class="text-gray-400">Testimonials from our satisfied clients</p>
            </div>
            <div class="max-w-4xl mx-auto">
                <?php
                $stmt = $pdo->query("SELECT * FROM testimonials WHERE status='approved' ORDER BY created_at DESC LIMIT 6");
                $testimonials = $stmt->fetchAll();
                if (!empty($testimonials)):
                    foreach ($testimonials as $index => $testimonial):
                ?>
                <div class="testimonial-item glass-card p-8 text-center <?php echo $index > 0 ? 'hidden' : ''; ?> animate-on-scroll">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($testimonial['name']); ?>&background=6D071A&color=fff" alt="Student" class="w-20 h-20 rounded-full mx-auto mb-4">
                    <div class="flex justify-center mb-3">
                        <?php for($i=0;$i<$testimonial['rating'];$i++): ?><span class="text-gold-accent">★</span><?php endfor; ?>
                        <?php for($i=$testimonial['rating'];$i<5;$i++): ?><span class="text-gray-600">★</span><?php endfor; ?>
                    </div>
                    <p class="text-lg italic mb-4">"<?php echo htmlspecialchars($testimonial['comment']); ?>"</p>
                    <h4 class="font-semibold"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                    <p class="text-gray-400 text-sm">Verified Customer</p>
                </div>
                <?php endforeach; else: ?>
                <div class="testimonial-item glass-card p-8 text-center animate-on-scroll">
                    <img src="https://ui-avatars.com/api/?name=Student+One&background=6D071A&color=fff" alt="Student" class="w-20 h-20 rounded-full mx-auto mb-4">
                    <div class="flex justify-center mb-3">
                        <?php for($i=0;$i<5;$i++): ?><span class="text-gold-accent">★</span><?php endfor; ?>
                    </div>
                    <p class="text-lg italic mb-4">"SKS helped me finish my assignment on time with excellent quality. Highly recommended!"</p>
                    <h4 class="font-semibold">Agus Setiawan</h4>
                    <p class="text-gray-400 text-sm">Computer Science Student</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">Meet Our Team</h2>
                <p class="text-gray-400">The founders and administrators behind SKS</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                $admins = [
                    ['name' => 'Aufa Hazimul Fikri', 'photo' => 'aufa.jpeg', 'ig' => 'ternyata_aupa', 'wa' => '08895761323', 'email' => 'aufafikri@gmail.com'],
                    ['name' => 'Mohammad Hadi Sofa', 'photo' => 'hadi.jpg', 'ig' => 'hadiiisfa_', 'wa' => '08123456789', 'email' => 'mohammadhadisofa@gmail.com'],
                    ['name' => 'Selvy Ana Safara', 'photo' => 'selvy.jpeg', 'ig' => 'slvysfraa_', 'wa' => '082328299652', 'email' => 'slvysfra36@gmail.com']
                ];
                foreach ($admins as $admin): ?>
                <div class="glass-card p-6 text-center animate-on-scroll glow-effect">
                    <img src="assets/img/admin/<?php echo $admin['photo']; ?>" alt="<?php echo $admin['name']; ?>" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover border-4 border-gold-accent">
                    <h3 class="text-xl font-semibold mb-1"><?php echo $admin['name']; ?></h3>
                    <p class="text-gold-accent mb-4">Founder & Admin SKS</p>
                    <div class="flex justify-center space-x-4">
                        <a href="https://www.instagram.com/<?php echo $admin['ig']; ?>" class="text-gray-400 hover:text-gold-accent transition" target="_blank">IG</a>
                        <a href="https://wa.me/<?php echo $admin['wa']; ?>" class="text-gray-400 hover:text-gold-accent transition" target="_blank">WA</a>
                        <a href="mailto:<?php echo $admin['email']; ?>" class="text-gray-400 hover:text-gold-accent transition" target="_blank">EM</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-dark-burgundy">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold font-poppins mb-4">Contact Us</h2>
                <p class="text-gray-400">Get in touch with us for any questions</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="animate-on-scroll">
                    <div class="glass-card p-8">
                        <h3 class="text-2xl font-semibold mb-6 text-gold-accent">Contact Information</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <span class="text-2xl mr-4">✆</span>
                                <div>
                                    <p class="font-semibold">WhatsApp</p>
                                    <p class="text-gray-400">08895761323(Aufa)<br>085713048155 (Hadi)<br>082328299652 (Selvy)</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <span class="text-2xl mr-4">🅾</span>
                                <div>
                                    <p class="font-semibold">Instagram</p>
                                    <p class="text-gray-400">@ternyata_aupa (aufa)<br>@hadiiisfa_ (hadi)<br>@slvysfraa_ (selvy)</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <span class="text-2xl mr-4">✉</span>
                                <div>
                                    <p class="font-semibold">Email</p>
                                    <p class="text-gray-400">aufafikri@gmail.com (aufa)<br>mohammadhadisofa@gmail.com (hadi)<br>slvysfra36@gmail.com (selvy)</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <span class="text-2xl mr-4">📍</span>
                                <div>
                                    <p class="font-semibold">Address</p>
                                    <p class="text-gray-400">Universitas PGRI Semarang</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="animate-on-scroll">
                    <div class="glass-card p-8">
                        <h3 class="text-2xl font-semibold mb-6 text-gold-accent">Send Message</h3>
                        <form action="auth/contact_process.php" method="POST">
                            <div class="mb-4">
                                <input type="text" name="name" placeholder="Your Name" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                            </div>
                            <div class="mb-4">
                                <input type="email" name="email" placeholder="Your Email" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent">
                            </div>
                            <div class="mb-4">
                                <textarea name="message" rows="4" placeholder="Your Message" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-gold-accent"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-maroon hover:bg-dark-burgundy text-white py-3 rounded-lg font-semibold transition">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 bg-soft-black border-t border-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold font-poppins mb-4">
                        <span class="text-gold-accent">SKS</span><br>
                        <span class="text-gold-accent text-sm">Sistem Kebut Semalam</span>
                    </h3>
                    <p class="text-gray-400 text-sm">Professional academic assistance for students since 2026.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-gold-accent">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition">About</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition">Services</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-gold-accent">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Papers & Essays</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Programming</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Design</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Presentations</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-gold-accent">Follow Us</h4>
                    <div class="flex space-x-4">
                        <ul>
                            <li><a href="https://www.instagram.com/hadiiisfa_" class="text-gray-400 hover:text-gold-accent transition text-xl">🅾 Instagram</a></li>
                            <li><a href="https://wa.me/6285713048155" class="text-gray-400 hover:text-gold-accent transition text-xl" target="_blank">✆ WhatsApp</a></li>
                            <li><a href="mailto:mohammadhadisofa@gmail.com" class="text-gray-400 hover:text-gold-accent transition text-xl">✉ Email</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-6 text-center">
                <p class="text-gray-400">&copy; 2026 SKS - Sistem Kebut Semalam. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6285713048155" class="whatsapp-float" target="_blank">
        <span class="text-3xl">💬</span>
    </a>
    <script src="assets/js/main.js"></script>
</body>
</html>
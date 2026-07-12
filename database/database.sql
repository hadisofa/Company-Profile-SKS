-- Database: sks_db
CREATE DATABASE IF NOT EXISTS sks_db;
USE sks_db;

-- Table: admins
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    position VARCHAR(100) DEFAULT 'Founder & Admin SKS',
    photo VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    service_type VARCHAR(100),
    deadline DATETIME,
    price DECIMAL(10,2),
    status ENUM('pending', 'awaiting_payment', 'paid', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    payment_proof VARCHAR(255),
    file_path VARCHAR(255),
    is_viewed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table: order_files (untuk file yang diupload admin untuk user)
CREATE TABLE order_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    file_path VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Table: testimonials
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_id INT,
    name VARCHAR(100) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.jpg',
    rating INT DEFAULT 5,
    comment TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    is_viewed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table: contacts
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    is_viewed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    admin_id INT NULL,
    type ENUM('order_created', 'payment_verified', 'order_completed', 'testimonial_received', 'contact_received', 'order_cancelled') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    related_id INT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table: services
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    icon VARCHAR(50) NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price_min DECIMAL(10,2) DEFAULT 0,
    price_max DECIMAL(10,2) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dummy admin data
INSERT INTO admins (full_name, username, email, password, position, photo) VALUES
('Aufa Hazimul Fikri', 'aufa', 'aufa@sks.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Founder & Admin SKS', 'aufa.jpg'),
('Mohammad Hadi Sofa', 'hadi', 'hadi@sks.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Founder & Admin SKS', 'hadi.jpg'),
('Selvy Ana Safara', 'selvy', 'selvy@sks.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Founder & Admin SKS', 'selvy.jpg');

-- Default password is 'password' for all admins

-- Default services data
INSERT INTO services (icon, title, description, price_min, price_max, is_active) VALUES
('📄', 'Papers / Essays', 'Professional writing for essays, research papers, and academic articles.', 50000, 200000, 1),
('📊', 'PowerPoint Presentations', 'Creative and professional presentation slides for any topic.', 75000, 250000, 1),
('💻', 'Coding / Programming', 'Expert programming help in various languages and frameworks.', 100000, 500000, 1),
('🎨', 'UI/UX Design', 'Modern and user-friendly interface design for projects.', 100000, 400000, 1),
('🎬', 'Video Editing', 'Professional video editing for assignments and projects.', 125000, 600000, 1),
('🖼️', 'Graphic Design', 'Creative graphic design for posters, logos, and more.', 50000, 300000, 1),
('🧪', 'Lab Reports', 'Detailed and accurate lab report writing.', 50000, 150000, 1),
('📚', 'School Assignments', 'Complete assistance for all school level tasks.', 25000, 100000, 1),
('🎓', 'College Assignments', 'Advanced academic help for college students.', 75000, 300000, 1);

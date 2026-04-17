-- AgriCart Ordering System - Database Setup
-- MySQL 5.7+ / MariaDB 10.3+  |  Default password for all demo accounts: password

-- CREATE DATABASE IF NOT EXISTS agricart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE agricart;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
    phone VARCHAR(20),
    address TEXT,
    avatar VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active','inactive','banned') DEFAULT 'active',
    email_verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    icon VARCHAR(60) DEFAULT 'fa-leaf',
    description TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    stock INT NOT NULL DEFAULT 0,
    unit VARCHAR(30) DEFAULT 'kg',
    image VARCHAR(255) DEFAULT 'no-image.png',
    status ENUM('active','inactive','pending') DEFAULT 'pending',
    featured TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    buyer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_fee DECIMAL(10,2) DEFAULT 0.00,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('pending','confirmed','processing','shipped','delivered','cancelled','refunded') DEFAULT 'pending',
    payment_method ENUM('cod','gcash','bank_transfer','paypal') DEFAULT 'cod',
    payment_status ENUM('unpaid','paid','refunded') DEFAULT 'unpaid',
    shipping_address TEXT NOT NULL,
    notes TEXT,
    tracking_number VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    seller_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (seller_id) REFERENCES users(id)
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (buyer_id, product_id),
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (buyer_id, product_id),
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    type ENUM('percentage','fixed') DEFAULT 'percentage',
    value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    max_uses INT DEFAULT 100,
    used_count INT DEFAULT 0,
    expires_at DATE,
    status ENUM('active','inactive') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('order','promotion','system','payment') DEFAULT 'system',
    is_read TINYINT(1) DEFAULT 0,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    buyer_id INT NOT NULL,
    order_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review (product_id, buyer_id, order_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE payouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method ENUM('gcash','bank_transfer','paypal') NOT NULL,
    account_details VARCHAR(255),
    status ENUM('pending','approved','rejected','completed') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Demo accounts (password: password)
INSERT INTO users (name, email, password, role, status, email_verified) VALUES
('AgriCart Admin', 'admin@agricart.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', 1),
('Juan Dela Cruz', 'seller@agricart.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', 'active', 1),
('Maria Santos', 'buyer@agricart.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 1);

INSERT INTO categories (name, slug, icon, description, status) VALUES
('Vegetables', 'vegetables', 'fa-carrot', 'Fresh farm vegetables', 'active'),
('Fruits', 'fruits', 'fa-apple-alt', 'Organic and fresh fruits', 'active'),
('Grains & Rice', 'grains-rice', 'fa-seedling', 'Rice, corn, wheat and more', 'active'),
('Herbs & Spices', 'herbs-spices', 'fa-spa', 'Aromatic herbs and spices', 'active'),
('Dairy & Eggs', 'dairy-eggs', 'fa-egg', 'Farm-fresh dairy and eggs', 'active'),
('Poultry & Meat', 'poultry-meat', 'fa-drumstick-bite', 'Freshly butchered meats', 'active');

INSERT INTO products (seller_id, category_id, name, slug, description, price, stock, unit, status, featured) VALUES
(2,1,'Fresh Ampalaya','fresh-ampalaya','Freshly harvested bitter melon from the farm.',45.00,100,'kg','active',1),
(2,2,'Sweet Carabao Mango','sweet-carabao-mango','Premium Philippine carabao mangoes, sweet and ripe.',120.00,200,'kg','active',1),
(2,3,'Sinandomeng Rice','sinandomeng-rice','Premium quality sinandomeng rice, freshly milled.',55.00,500,'kg','active',1),
(2,1,'Pechay Tagalog','pechay-tagalog','Crisp and fresh pechay direct from Benguet.',30.00,80,'bundle','active',0),
(2,2,'Fresh Lakatan Banana','fresh-lakatan-banana','Sweet lakatan bananas, ready to eat.',60.00,150,'kg','active',1),
(2,4,'Fresh Ginger','fresh-ginger','Organically grown fresh ginger root.',80.00,60,'kg','active',0);

INSERT INTO promotions (code, description, type, value, min_order, max_uses, status, created_by) VALUES
('FRESH10','10% off your first order','percentage',10.00,0,999,'active',1),
('SAVE50','Flat ₱50 off orders over ₱300','fixed',50.00,300,500,'active',1);

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name','AgriCart'),('site_tagline','Fresh From Farm To Your Table'),
('currency','PHP'),('currency_symbol','₱'),
('shipping_fee','50'),('free_shipping_min','500'),('tax_rate','0'),
('contact_email','support@agricart.com'),('contact_phone','+63 912 345 6789'),
('address','Calamba, Laguna, Philippines');

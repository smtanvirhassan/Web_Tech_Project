CREATE DATABASE IF NOT EXISTS kenakata_bd
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kenakata_bd;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'customer',
    avatar VARCHAR(100) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE,
    image_url VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(60) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT NULL,
    rating_text VARCHAR(60) NOT NULL DEFAULT '4.8 (new)',
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    stock INT NOT NULL DEFAULT 20,
    is_bestseller TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    division VARCHAR(40) NOT NULL,
    address VARCHAR(500) NOT NULL,
    delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(20) NOT NULL,
    wallet_number VARCHAR(20) NOT NULL DEFAULT '',
    trx_id VARCHAR(50) NOT NULL DEFAULT '',
    card_last4 VARCHAR(4) NOT NULL DEFAULT '',
    coupon_code VARCHAR(30) NOT NULL DEFAULT '',
    subtotal DECIMAL(10,2) NOT NULL,
    cash_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT DEFAULT NULL,
    product_name VARCHAR(120) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    line_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    message VARCHAR(500) NOT NULL,
    location VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    topic VARCHAR(40) NOT NULL,
    message VARCHAR(1000) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_product (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT IGNORE INTO users (name, username, email, phone, password_hash, role) VALUES
('Administrator', 'admin', 'admin@kenakatabd.example', '01700000001',
 '$2y$12$m4BwgAfxybAksrD1i3rOQ.rED9Bsni5V7Br1Ni3ld09sft1kBEkbe', 'admin'),
('Rahim Uddin', 'rahim', 'rahim@example.com', '01712345678',
 '$2y$12$ijfQ0kdUgvPfXBx/XDf.uOjXHYZ0p6T2Qr3gvxv9gYjYDHiedFtJS', 'customer');

INSERT IGNORE INTO categories (name, image_url) VALUES
('Audio', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop'),
('Laptops', 'https://images.unsplash.com/photo-1588508065123-287b28e013da?q=80&w=600&auto=format&fit=crop'),
('Accessories', 'https://images.unsplash.com/photo-1593344484962-796055d4a3a4?q=80&w=600&auto=format&fit=crop'),
('Shoes', 'https://images.unsplash.com/photo-1679284392805-1b7f8e2e3f21?q=80&w=600&auto=format&fit=crop'),
('Cloths', 'https://t4.ftcdn.net/jpg/04/77/91/07/360_F_477910771_V79eDAiLQxW4igi1jRTyt77F4Lz3CanP.jpg'),
('Perfumes', 'https://afnan.com/cdn/shop/files/SupremacyCollectionsEditionSide_Gray.png?v=1729755757&width=600');

INSERT IGNORE INTO products
    (slug, name, category_id, price, old_price, rating_text, description, image, stock, is_bestseller)
VALUES
('headphones', 'Wireless headphones',
 (SELECT id FROM categories WHERE name = 'Audio'),
 1850.00, 2400.00, 'â˜… 4.8 (120+ sold)',
 'Comfortable wireless headphones with clear sound for music and calls.',
 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1170&auto=format&fit=crop', 25, 1),

('laptop', 'Slim laptop 14 inch',
 (SELECT id FROM categories WHERE name = 'Laptops'),
 58900.00, 62000.00, 'â˜… 4.7 (120+ sold)',
 'A light 14 inch laptop for study, work and everyday use.',
 'https://images.unsplash.com/photo-1588508065123-287b28e013da?q=80&w=687&auto=format&fit=crop', 10, 1),

('mouse', 'Wireless mouse',
 (SELECT id FROM categories WHERE name = 'Accessories'),
 950.00, 1200.00, 'â˜… 4.6 (120+ sold)',
 'A smooth wireless mouse with a comfortable grip.',
 'https://images.unsplash.com/photo-1593344484962-796055d4a3a4?q=80&w=715&auto=format&fit=crop', 40, 1),

('sneakers', 'Street sneakers',
 (SELECT id FROM categories WHERE name = 'Shoes'),
 3200.00, 4000.00, 'â˜… 4.8 (120+ sold)',
 'Casual sneakers that are comfortable for daily wear.',
 'https://images.unsplash.com/photo-1679284392805-1b7f8e2e3f21?q=80&w=1170&auto=format&fit=crop', 18, 1),

('shirt', 'Men Shirt',
 (SELECT id FROM categories WHERE name = 'Cloths'),
 1200.00, 1500.00, 'â˜… 4.7 (120+ sold)',
 'A stylish shirt in soft fabric for everyday wear.',
 'https://img.magnific.com/free-psd/view-hawaiian-shirt-with-clothing-rack_23-2150819228.jpg?semt=ais_hybrid&w=740&q=80', 30, 1),

('jacket', 'Men Jacket',
 (SELECT id FROM categories WHERE name = 'Cloths'),
 3200.00, 4500.00, 'â˜… 4.9 (120+ sold)',
 'A warm jacket that looks good in any season.',
 'https://img.drz.lazcdn.com/static/bd/p/55af46ff87f04a943bd55f17814098ee.jpg_720x720q80.jpg', 15, 1),

('leather-wallet', 'Leather wallet',
 (SELECT id FROM categories WHERE name = 'Accessories'),
 2450.00, 2900.00, 'â˜… 4.8 (80+ sold)',
 'Slim genuine leather wallet with multiple card slots.',
 'https://picsum.photos/id/26/400/400', 35, 0),

('wireless-earbuds', 'Wireless earbuds',
 (SELECT id FROM categories WHERE name = 'Audio'),
 1290.00, 1650.00, 'â˜… 4.6 (95+ sold)',
 'Compact earbuds with charging case and clear bass.',
 'https://picsum.photos/id/21/400/400', 30, 0),

('supremacy-gray', 'Supremacy Collectors Edition',
 (SELECT id FROM categories WHERE name = 'Perfumes'),
 250.00, 320.00, 'â˜… 4.7 (60+ sold)',
 'Long-lasting fresh woody fragrance sample.',
 'https://afnan.com/cdn/shop/files/SupremacyCollectionsEditionSide_Gray.png?v=1729755757&width=600', 50, 0),

('supremacy-oud', 'Supremacy In Oud',
 (SELECT id FROM categories WHERE name = 'Perfumes'),
 350.00, 420.00, 'â˜… 4.8 (70+ sold)',
 'Rich spicy oud fragrance with lasting projection.',
 'https://afnan.com/cdn/shop/files/SupremacyInOudSide.png?v=1727708952&width=600', 45, 0),

('supremacy-intense', 'Supremacy Intense',
 (SELECT id FROM categories WHERE name = 'Perfumes'),
 180.00, 250.00, 'â˜… 4.5 (50+ sold)',
 'Bold evening scent crafted for daily and special wear.',
 'https://afnan.com/cdn/shop/files/SupremacyIntenseSide_96a7e912-c9bc-41ab-af56-8f422b023655.png?v=1727708940&width=600', 40, 0),

('supremacy-silver', 'Supremacy Silver',
 (SELECT id FROM categories WHERE name = 'Perfumes'),
 450.00, 550.00, 'â˜… 4.9 (90+ sold)',
 'Crisp fruity and musky fragrance ideal for warm weather.',
 'https://afnan.com/cdn/shop/files/SupremacySilverSide_1.png?v=1727708928&width=600', 35, 0);

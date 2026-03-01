-- HealthCare Pharmacy DB
-- Import this into phpMyAdmin (MySQL/MariaDB)
-- Charset: utf8mb4, Engine: InnoDB

SET FOREIGN_KEY_CHECKS=0;

CREATE DATABASE IF NOT EXISTS healthcare_pharmacy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE healthcare_pharmacy;

-- =========================
-- USERS
-- =========================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  totp_secret VARCHAR(64) NULL,
  totp_enabled TINYINT(1) NOT NULL DEFAULT 0,
  phone VARCHAR(40) NULL,
  address TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- CATEGORIES / BRANDS
-- =========================
DROP TABLE IF EXISTS categories;
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS brands;
CREATE TABLE brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- PRODUCTS
-- =========================
DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  brand_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  description TEXT NULL,
  dosage TEXT NULL,
  warnings TEXT NULL,
  image VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_products_brand FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_products_name (name),
  INDEX idx_products_price (price),
  INDEX idx_products_stock (stock)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- ORDERS
-- =========================
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  order_number VARCHAR(40) NOT NULL UNIQUE,
  status ENUM('Pending','Verified','Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  payment_method ENUM('COD','BANK_TRANSFER') NOT NULL DEFAULT 'COD',
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  delivery_name VARCHAR(120) NOT NULL,
  delivery_phone VARCHAR(40) NOT NULL,
  delivery_address TEXT NOT NULL,
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_orders_user (user_id),
  INDEX idx_orders_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS order_items;
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(200) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  qty INT NOT NULL DEFAULT 1,
  line_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_order_items_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- PAYMENTS
-- =========================
DROP TABLE IF EXISTS payments;
CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL UNIQUE,
  method ENUM('COD','BANK_TRANSFER') NOT NULL,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status ENUM('Pending','Submitted','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  slip_path VARCHAR(255) NULL,
  admin_note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- PRESCRIPTIONS
-- =========================
DROP TABLE IF EXISTS prescriptions;
CREATE TABLE prescriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  admin_note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  CONSTRAINT fk_prescriptions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_prescriptions_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- SETTINGS (single row)
-- =========================
DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
  id INT PRIMARY KEY,
  site_name VARCHAR(120) NOT NULL,
  hotline VARCHAR(50) NULL,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  bank_name VARCHAR(120) NULL,
  bank_account_name VARCHAR(120) NULL,
  bank_account_number VARCHAR(80) NULL,
  bank_branch VARCHAR(120) NULL,
  facebook VARCHAR(255) NULL,
  instagram VARCHAR(255) NULL,
  whatsapp VARCHAR(255) NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- CONTACT MESSAGES
-- =========================
DROP TABLE IF EXISTS contact_messages;
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================
-- SEED DATA
-- =========================

-- Admin user (password: Admin@123)
INSERT INTO users (id,name,email,password_hash,role) VALUES
(1,'Admin','admin@pharmacy.com','$2y$10$V8x9cg6JuXpeKPMcFzB.wedjwt/9U6wuP1UpTHH7bePpfUXfHbyOG','admin')
ON DUPLICATE KEY UPDATE email=VALUES(email);

INSERT INTO categories (id,name) VALUES
(1,'Pain Relief'),
(2,'Cold & Flu'),
(3,'Vitamins & Supplements'),
(4,'Diabetes Care'),
(5,'Skin Care'),
(6,'First Aid')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO brands (id,name) VALUES
(1,'HealthCare'),
(2,'MediPlus'),
(3,'LifeCare'),
(4,'VitaPro'),
(5,'DermSafe'),
(6,'GlucoCheck')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- 20 Products
INSERT INTO products (id,category_id,brand_id,name,price,stock,description,dosage,warnings,image,is_active) VALUES
(1,1,2,'Paracetamol 500mg (10 tablets)',120.00,150,'Pain & fever relief tablet.','Adults: 1 tablet every 4–6 hours. Max 8 tablets/day.','Do not exceed recommended dose. Avoid alcohol.','med01.jpg',1),
(2,1,3,'Ibuprofen 200mg (10 tablets)',280.00,90,'Anti-inflammatory pain relief.','Adults: 1 tablet every 6–8 hours after meals.','Not for gastric ulcers. Avoid in late pregnancy.','med02.jpg',1),
(3,2,1,'Cough Syrup 100ml',650.00,60,'Soothes throat and relieves cough.','10ml twice daily.','Do not drive if drowsy.','med03.jpg',1),
(4,2,2,'Antihistamine Tablets (10)',420.00,70,'Allergy relief for sneezing/runny nose.','1 tablet daily.','May cause drowsiness.','med04.jpg',1),
(5,3,4,'Vitamin C 1000mg (30)',1800.00,40,'Immune support supplement.','1 tablet daily after meals.','Consult doctor if kidney stones history.','med05.jpg',1),
(6,3,4,'Multivitamin (30)',2200.00,35,'Daily vitamins and minerals.','1 tablet daily.','Do not exceed dose.','med06.jpg',1),
(7,4,6,'Glucometer Strips (50)',3500.00,25,'Blood glucose test strips.','Use with compatible glucometer.','Store in cool dry place.','med07.jpg',1),
(8,4,6,'Insulin Syringes (10)',900.00,55,'Sterile insulin syringes.','Use as prescribed.','Single use only.','med08.jpg',1),
(9,5,5,'Aloe Moisturizing Gel 100ml',950.00,32,'Hydrating gel for dry skin.','Apply 1–2 times/day.','Avoid contact with eyes.','med09.jpg',1),
(10,5,5,'Anti-Acne Face Wash 150ml',1200.00,28,'Cleanses and helps reduce acne.','Use twice daily.','Stop if irritation occurs.','med10.jpg',1),
(11,6,1,'First Aid Kit (Basic)',2800.00,14,'Basic first aid essentials for home.','Use as needed.','Keep out of children reach.','med11.jpg',1),
(12,6,1,'Antiseptic Solution 200ml',780.00,48,'Cleans minor cuts and wounds.','Apply on affected area.','For external use only.','med12.jpg',1),
(13,1,2,'Diclofenac Gel 30g',650.00,22,'Topical pain relief gel.','Apply thin layer 3–4 times/day.','Avoid broken skin.','med13.jpg',1),
(14,2,1,'Nasal Spray 15ml',980.00,18,'Relieves nasal congestion.','1–2 sprays each nostril twice daily.','Do not use more than 3 days continuously.','med14.jpg',1),
(15,3,4,'Zinc Tablets (30)',1600.00,26,'Supports immunity and skin health.','1 tablet daily.','May cause nausea on empty stomach.','med15.jpg',1),
(16,5,5,'Sunscreen SPF 50 60ml',2400.00,12,'High protection sunscreen.','Apply 15 min before sun exposure. Reapply every 2 hours.','Avoid eye area.','med16.jpg',1),
(17,6,3,'Digital Thermometer',950.00,30,'Fast and accurate temperature reading.','Use per instructions.','Clean after each use.','med17.jpg',1),
(18,4,6,'Lancets (100)',1100.00,20,'Sterile lancets for glucose testing.','Single use.','Dispose safely.','med18.jpg',1),
(19,2,2,'Throat Lozenges (12)',350.00,85,'Soothes sore throat.','1 lozenge every 2–3 hours.','Not for children under 6.','med19.jpg',1),
(20,3,4,'Omega-3 Capsules (30)',3200.00,16,'Heart and brain support supplement.','1 capsule daily with meal.','Consult doctor if on blood thinners.','med20.jpg',1)
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO settings (id,site_name,hotline,delivery_fee,bank_name,bank_account_name,bank_account_number,bank_branch,facebook,instagram,whatsapp,updated_at) VALUES
(1,'HealthCare Pharmacy','011-555-1234',250.00,'Bank of Ceylon','HealthCare Pharmacy','123-456-7890','Pettah Branch','https://facebook.com/healthcarepharmacy','https://instagram.com/healthcarepharmacy','https://wa.me/94770000000',NOW())
ON DUPLICATE KEY UPDATE site_name=VALUES(site_name);

SET FOREIGN_KEY_CHECKS=1;

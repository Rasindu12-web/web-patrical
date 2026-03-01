-- Livera Service Center DB
-- Import this into phpMyAdmin (MySQL/MariaDB)
-- Charset: utf8mb4, Engine: InnoDB

SET FOREIGN_KEY_CHECKS=0;

CREATE DATABASE IF NOT EXISTS service_center
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE service_center;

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
(1,'Plumbing'),
(2,'Water Services'),
(3,'Electrical'),
(4,'Cleaning'),
(5,'Home Maintenance')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO brands (id,name) VALUES
(1,'General')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- 20 Products
INSERT INTO products (id,category_id,brand_id,name,price,stock,description,dosage,warnings,image,is_active) VALUES
(1,1,1,'Leak Fixing & Tap Repair',1500.00,1,'Fix leaking taps, pipes and minor plumbing issues at home or office.','Inspection, leak detection, basic parts replacement (if required).','Parts cost may be extra. Same-day availability in Colombo/Negombo.','plumbing.svg',1),
(2,2,1,'Water Tank Cleaning',6500.00,1,'Professional cleaning for overhead/ground water tanks with safety steps.','Drain, scrub, disinfect, refill guidance.','Customer should provide water supply access; time depends on tank size.','water.svg',1),
(3,3,1,'Electrical Wiring & Socket Fix',2500.00,1,'Repair faulty switches, sockets and small wiring issues.','Safety check, replacement of damaged sockets/switches.','Major rewiring quoted after inspection. Power must be turned off during work.','electrical.svg',1),
(4,4,1,'Deep Cleaning (Home/Office)',8500.00,1,'Deep cleaning for floors, bathrooms, kitchen and common areas.','Cleaning team, equipment & materials (standard).','Extra charges for heavy stains / post-construction cleaning.','cleaning.svg',1),
(5,5,1,'General Home Maintenance',3000.00,1,'Minor repairs and maintenance work (doors, hinges, shelves, fittings).','Inspection + small fixes, tightening, alignment.','If materials are needed, we will confirm cost before proceeding.','maintenance.svg',1)
ON DUPLICATE KEY UPDATE name=VALUES(name), price=VALUES(price), description=VALUES(description), dosage=VALUES(dosage), warnings=VALUES(warnings), image=VALUES(image), is_active=VALUES(is_active);

INSERT INTO settings (id,site_name,hotline,delivery_fee,bank_name,bank_account_name,bank_account_number,bank_branch,facebook,instagram,whatsapp,updated_at) VALUES
(1,'Livera Service Center','011-555-1234',0.00,'','','','','','','0703411461',NOW())
ON DUPLICATE KEY UPDATE site_name=VALUES(site_name);


-- =========================
-- SERVICE REQUESTS
-- =========================
DROP TABLE IF EXISTS service_requests;
CREATE TABLE service_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_id INT NULL,
  category_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(190) NULL,
  address VARCHAR(500) NOT NULL,
  preferred_date VARCHAR(120) NULL,
  notes TEXT NULL,
  status ENUM('new','contacted','scheduled','completed','cancelled') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  KEY idx_status (status),
  KEY idx_category (category_id),
  CONSTRAINT fk_req_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  CONSTRAINT fk_req_service FOREIGN KEY (service_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;


 // Hanscube IMS — Database Schema (Updated) //                        
 // Design: Third Normal Form (3NF)  //                                
 // Run this in phpMyAdmin before starting the app  //                 

CREATE DATABASE IF NOT EXISTS hanscube_ims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hanscube_ims;

 //Users //
CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(60)  NOT NULL UNIQUE,
    email      VARCHAR(120) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    full_name  TEXT,
    phone      TEXT,
    address    TEXT,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

// Categories //
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(80) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categories (name, description) VALUES
('Electronics',    'Phones, laptops, gadgets'),
('Clothing',       'Shirts, trousers, shoes'),
('Food & Grocery', 'Dry foods, beverages, snacks'),
('Stationery',     'Pens, books, office supplies'),
('Hardware',       'Tools and building materials');

// Products //
CREATE TABLE IF NOT EXISTS products (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150)  NOT NULL,
    sku             VARCHAR(60)   NOT NULL UNIQUE,
    description     TEXT,
    specifications  TEXT,
    category_id     INT UNSIGNED  NOT NULL,
    quantity        INT           NOT NULL DEFAULT 0,
    buying_price    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    selling_price   DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    supplier_name   TEXT,
    image           VARCHAR(255)  DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

INSERT INTO products (name, sku, description, specifications, category_id, quantity, buying_price, selling_price) VALUES
('Samsung Galaxy A15', 'ELC-001', '6.5-inch Android smartphone 128GB',
 'Screen: 6.5" Super AMOLED\nRAM: 4GB\nStorage: 128GB\nCamera: 50MP\nBattery: 5000mAh\nOS: Android 14',
 1, 25, 380000, 450000),
('HP Laptop 15s', 'ELC-002', 'Intel Core i3, 8GB RAM, 256GB SSD',
 'Processor: Intel Core i3-1215U\nRAM: 8GB DDR4\nStorage: 256GB SSD\nDisplay: 15.6" FHD\nOS: Windows 11',
 1, 10, 850000, 1050000),
('Wireless Earbuds', 'ELC-003', 'Bluetooth 5.0 noise-cancelling',
 'Bluetooth: 5.0\nBattery: 6hrs + 24hrs case\nNoise Cancellation: Active\nWaterproof: IPX5',
 1, 40, 45000, 75000),
('Men''s Polo Shirt', 'CLO-001', 'Cotton polo available S-XXL',
 'Material: 100% Cotton\nSizes: S, M, L, XL, XXL\nColors: White, Navy, Black\nWashable: Machine wash',
 2, 60, 15000, 28000),
('Canvas Sneakers', 'CLO-002', 'Unisex sizes 38-45',
 'Material: Canvas upper, rubber sole\nSizes: 38-45\nColors: White, Black, Grey',
 2, 30, 22000, 45000),
('Basmati Rice 5kg', 'FGR-001', 'Premium long-grain basmati',
 'Weight: 5kg\nType: Long grain Basmati\nOrigin: Pakistan\nShelf life: 12 months',
 3, 100, 12000, 18000),
('A4 Ream Paper', 'STA-001', '500 sheets 80gsm',
 'Size: A4 (210x297mm)\nWeight: 80gsm\nSheets: 500 per ream\nBrand: Double A',
 4, 200, 10000, 14000),
('Ball-peen Hammer', 'HDW-001', '500g steel hammer',
 'Weight: 500g\nHandle: Fiberglass\nHead: Forged steel\nLength: 30cm',
 5, 50, 8000, 15000);

//  Sales //
CREATE TABLE IF NOT EXISTS sales (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    customer_name   TEXT,
    customer_phone  TEXT,
    total_amount    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    payment_method  ENUM('cash','mobile_money','bank_transfer','card') NOT NULL DEFAULT 'cash',
    notes           TEXT,
    sale_date       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sale_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

// Sale Items //
CREATE TABLE IF NOT EXISTS sale_items (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sale_id     INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED NOT NULL,
    quantity    INT           NOT NULL,
    unit_price  DECIMAL(12,2) NOT NULL,
    subtotal    DECIMAL(14,2) NOT NULL,
    CONSTRAINT fk_si_sale    FOREIGN KEY (sale_id)    REFERENCES sales(id) ON DELETE CASCADE,
    CONSTRAINT fk_si_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

// Bookings / Pre-orders //
-- Booking lasts 72 hours; expires_at is computed at insert time
CREATE TABLE IF NOT EXISTS bookings (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    product_id     INT UNSIGNED NOT NULL,
    quantity       INT          NOT NULL DEFAULT 1,
    customer_name  TEXT,
    customer_phone TEXT,
    notes          TEXT,
    status         ENUM('pending','completed','expired','cancelled') NOT NULL DEFAULT 'pending',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at     TIMESTAMP NOT NULL,
    CONSTRAINT fk_booking_user    FOREIGN KEY (user_id)    REFERENCES users(id),
    CONSTRAINT fk_booking_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- Admin account: run public/setup.php after importing this file

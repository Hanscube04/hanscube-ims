
// Migration — Run hii kama tayari uliimport schema ya zamani           //
// Inaweka: specifications column + bookings table  //
USE hanscube_ims;

-- 1. Ongeza specifications kwenye products table
ALTER TABLE products
    ADD COLUMN IF NOT EXISTS specifications TEXT AFTER description,
    ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL AFTER supplier_name;

-- 2. Ongeza bookings table (72hr pre-orders)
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

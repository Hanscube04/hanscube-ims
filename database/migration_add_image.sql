╗
//  Migration: Add image column to products table            //
// Run this ONLY if you already imported schema.sql before   //

USE hanscube_ims;

ALTER TABLE products
ADD COLUMN image VARCHAR(255) DEFAULT NULL
AFTER supplier_name;

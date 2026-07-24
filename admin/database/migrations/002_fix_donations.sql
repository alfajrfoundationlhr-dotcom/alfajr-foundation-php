-- Migration: Fix Donations Table Columns
-- Reversible: Yes (ALTER TABLE donations DROP COLUMN ...)

USE alfajr_foundation_admin;

ALTER TABLE donations
ADD COLUMN title VARCHAR(255) NOT NULL AFTER id,
ADD COLUMN slug VARCHAR(255) NOT NULL AFTER title,
ADD COLUMN image VARCHAR(255) NULL AFTER slug,
ADD COLUMN short_description TEXT NULL AFTER image,
ADD COLUMN bank_name VARCHAR(255) NULL AFTER description,
ADD COLUMN account_title VARCHAR(255) NULL AFTER bank_name,
ADD COLUMN account_number VARCHAR(100) NULL AFTER account_title,
ADD COLUMN iban VARCHAR(100) NULL AFTER account_number,
ADD COLUMN featured TINYINT(1) NOT NULL DEFAULT 0 AFTER iban,
ADD COLUMN display_order INT NOT NULL DEFAULT 0 AFTER featured,
ADD COLUMN updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at,
ADD UNIQUE KEY unique_donation_slug (slug);

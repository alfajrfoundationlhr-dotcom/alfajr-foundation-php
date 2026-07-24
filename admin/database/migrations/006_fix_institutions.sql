-- Migration: Fix Institutions Table Columns
-- Reversible: Yes (ALTER TABLE institutions DROP COLUMN ...)

USE alfajr_foundation_admin;

ALTER TABLE institutions
ADD COLUMN slug VARCHAR(255) NOT NULL AFTER name,
ADD COLUMN short_description TEXT NULL AFTER category,
MODIFY COLUMN description LONGTEXT NULL,
ADD COLUMN featured TINYINT(1) NOT NULL DEFAULT 0 AFTER image,
ADD COLUMN display_order INT NOT NULL DEFAULT 0 AFTER featured,
ADD COLUMN title VARCHAR(255) NULL AFTER display_order,
ADD COLUMN sort_order INT NOT NULL DEFAULT 0 AFTER title,
ADD COLUMN updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at,
ADD UNIQUE KEY unique_institution_slug (slug);

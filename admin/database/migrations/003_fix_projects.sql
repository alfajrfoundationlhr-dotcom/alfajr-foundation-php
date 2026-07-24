-- Migration: Fix Projects Table Columns
-- Reversible: Yes (ALTER TABLE projects DROP COLUMN ...)

USE alfajr_foundation_admin;

ALTER TABLE projects
ADD COLUMN slug VARCHAR(255) NOT NULL AFTER title,
ADD COLUMN short_description TEXT NULL AFTER slug,
MODIFY COLUMN description LONGTEXT NULL,
ADD COLUMN featured TINYINT(1) NOT NULL DEFAULT 0 AFTER image,
ADD COLUMN display_order INT NOT NULL DEFAULT 0 AFTER featured,
ADD COLUMN meta_title VARCHAR(255) NULL AFTER status,
ADD COLUMN meta_description TEXT NULL AFTER meta_title,
ADD COLUMN updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at,
ADD UNIQUE KEY unique_project_slug (slug);

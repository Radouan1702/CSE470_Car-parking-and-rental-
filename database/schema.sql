-- =====================================================
-- CarPR Database Schema - Complete SQL
-- =====================================================
-- This file contains the complete database structure
-- for the User-Provider-Admin role system
-- =====================================================

-- Table: roles
-- Description: Stores the three main roles (admin, provider, user)
CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL UNIQUE,
  `description` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: users
-- Description: Stores user information with role assignments
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `role_id` BIGINT UNSIGNED NOT NULL DEFAULT 3,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `email_verified_at` TIMESTAMP NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `profile_photo` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'active',
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `users_role_id_foreign` 
    FOREIGN KEY (`role_id`) 
    REFERENCES `roles` (`id`) 
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: providers
-- Description: Stores provider-specific information and verification status
CREATE TABLE `providers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `provider_type` ENUM('parking', 'vehicle', 'both') NOT NULL DEFAULT 'parking',
  `verification_status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  `verification_notes` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  CONSTRAINT `providers_user_id_foreign` 
    FOREIGN KEY (`user_id`) 
    REFERENCES `users` (`id`) 
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: password_reset_tokens
-- Description: Stores password reset tokens
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL PRIMARY KEY,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: sessions
-- Description: Stores user session information
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: cache
-- Description: Stores cache entries
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: cache_locks
-- Description: Stores cache lock information
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: jobs
-- Description: Stores queued jobs
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: job_batches
-- Description: Stores job batch information
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL,
  `cancelled_at` INT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: failed_jobs
-- Description: Stores failed jobs
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `uuid` VARCHAR(255) NOT NULL UNIQUE,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SEED DATA
-- =====================================================

-- Insert default roles
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Administrator with full system access', NOW(), NOW()),
(2, 'provider', 'Service provider who can list parking spaces or vehicles', NOW(), NOW()),
(3, 'user', 'Regular user who can book parking spaces or rent vehicles', NOW(), NOW());

-- =====================================================
-- SAMPLE DATA (Optional - for testing)
-- =====================================================

-- Create a sample admin user
-- Password: password (hashed)
INSERT INTO `users` (`name`, `email`, `password`, `role_id`, `status`, `created_at`, `updated_at`) VALUES
('Admin User', 'admin@carpr.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'active', NOW(), NOW());

-- Create a sample provider user
INSERT INTO `users` (`name`, `email`, `password`, `role_id`, `phone`, `address`, `status`, `created_at`, `updated_at`) VALUES
('Provider User', 'provider@carpr.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, '+1234567890', '123 Provider St, City', 'active', NOW(), NOW());

-- Create provider record for the provider user (assuming user_id = 2)
INSERT INTO `providers` (`user_id`, `provider_type`, `verification_status`, `created_at`, `updated_at`) VALUES
(2, 'both', 'approved', NOW(), NOW());

-- Create a sample regular user
INSERT INTO `users` (`name`, `email`, `password`, `role_id`, `status`, `created_at`, `updated_at`) VALUES
('Regular User', 'user@carpr.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'active', NOW(), NOW());

-- =====================================================
-- INDEXES FOR PERFORMANCE
-- =====================================================

-- Add indexes for frequently queried columns
CREATE INDEX `idx_users_role_id` ON `users` (`role_id`);
CREATE INDEX `idx_users_email` ON `users` (`email`);
CREATE INDEX `idx_users_status` ON `users` (`status`);
CREATE INDEX `idx_providers_user_id` ON `providers` (`user_id`);
CREATE INDEX `idx_providers_verification_status` ON `providers` (`verification_status`);
CREATE INDEX `idx_providers_provider_type` ON `providers` (`provider_type`);

-- =====================================================
-- USEFUL QUERIES
-- =====================================================

/*
-- Get all providers with user information
SELECT 
    p.id,
    u.name as user_name,
    u.email,
    p.provider_type,
    p.verification_status,
    p.created_at
FROM providers p
INNER JOIN users u ON p.user_id = u.id
ORDER BY p.created_at DESC;

-- Get pending providers for admin review
SELECT 
    p.id,
    u.name,
    u.email,
    u.phone,
    p.provider_type,
    p.created_at
FROM providers p
INNER JOIN users u ON p.user_id = u.id
WHERE p.verification_status = 'pending'
ORDER BY p.created_at ASC;

-- Count users by role
SELECT 
    r.name as role_name,
    COUNT(u.id) as user_count
FROM roles r
LEFT JOIN users u ON r.id = u.role_id
GROUP BY r.id, r.name;

-- Get provider statistics
SELECT 
    provider_type,
    verification_status,
    COUNT(*) as count
FROM providers
GROUP BY provider_type, verification_status;
*/

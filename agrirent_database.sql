-- ============================================================
-- AGRI RENT DATABASE SCHEMA
-- Database Name: agrirent
-- Generated for XAMPP/MySQL
-- ============================================================

-- Create Database and Use it
CREATE DATABASE IF NOT EXISTS agrirent;
USE agrirent;

-- ============================================================
-- 1. USERS TABLE
-- Stores user registration and profile information
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `location` VARCHAR(200) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email_unique` (`email`),
    KEY `idx_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. EQUIPMENT TABLE
-- Master table for all rental equipment
-- ============================================================
CREATE TABLE IF NOT EXISTS `equipment` (
    `equipment_id` INT(11) NOT NULL AUTO_INCREMENT,
    `equipment_name` VARCHAR(150) NOT NULL,
    `equipment_type` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `price_per_day` INT(11) NOT NULL DEFAULT 0,
    `delivery_fee` INT(11) NOT NULL DEFAULT 0,
    `service_fee` INT(11) NOT NULL DEFAULT 0,
    `security_deposit` INT(11) NOT NULL DEFAULT 0,
    `availability_status` ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    `image_url` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`equipment_id`),
    KEY `idx_equipment_type` (`equipment_type`),
    KEY `idx_availability` (`availability_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. HARVESTER BOOKING TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `harvester_booking` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `equipment_id` INT(11) NOT NULL,
    `equipment_type` VARCHAR(100) NOT NULL,
    `equipment_name` VARCHAR(150) NOT NULL,
    `user_email` VARCHAR(100) NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `pickup_time` VARCHAR(20) NOT NULL,
    `delivery_address` TEXT NOT NULL,
    `contact_name` VARCHAR(100) NOT NULL,
    `contact_phone` VARCHAR(20) NOT NULL,
    `rental_days` INT(11) NOT NULL,
    `daily_price` INT(11) NOT NULL,
    `rental_amount` INT(11) NOT NULL,
    `delivery_fee` INT(11) NOT NULL,
    `service_fee` INT(11) NOT NULL,
    `security_deposit` INT(11) NOT NULL,
    `total_amount` INT(11) NOT NULL,
    `booking_status` ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user_email` (`user_email`),
    KEY `idx_equipment_id` (`equipment_id`),
    KEY `idx_booking_status` (`booking_status`),
    KEY `idx_dates` (`start_date`, `end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. ROTAVATOR BOOKING TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `rotavator_booking` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `equipment_id` INT(11) NOT NULL,
    `user_email` VARCHAR(100) NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `pickup_time` VARCHAR(20) NOT NULL,
    `delivery_address` TEXT NOT NULL,
    `contact_name` VARCHAR(100) NOT NULL,
    `contact_phone` VARCHAR(20) NOT NULL,
    `rental_days` INT(11) NOT NULL,
    `daily_price` DECIMAL(10,2) NOT NULL,
    `rental_amount` INT(11) NOT NULL,
    `delivery_fee` INT(11) NOT NULL,
    `service_fee` INT(11) NOT NULL,
    `security_deposit` INT(11) NOT NULL,
    `total_amount` INT(11) NOT NULL,
    `booking_status` ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user_email` (`user_email`),
    KEY `idx_equipment_id` (`equipment_id`),
    KEY `idx_booking_status` (`booking_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. MAHINDRA BOOKINGS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `mahindra_bookings` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `rental_start_date` DATE NOT NULL,
    `rental_end_date` DATE NOT NULL,
    `pickup_time` VARCHAR(20) NOT NULL,
    `delivery_address` TEXT NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `daily_price` INT(11) NOT NULL,
    `rental_days` INT(11) NOT NULL,
    `total_amount` INT(11) NOT NULL,
    `booking_status` ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_phone` (`phone`),
    KEY `idx_booking_status` (`booking_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. EMERGENCY TRANSPORT REQUESTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS `emergency_transport_requests` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `current_location` VARCHAR(255) NOT NULL,
    `destination` VARCHAR(255) NOT NULL,
    `contact_number` VARCHAR(20) NOT NULL,
    `emergency_details` TEXT NOT NULL,
    `request_status` ENUM('pending', 'accepted', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_contact_number` (`contact_number`),
    KEY `idx_request_status` (`request_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SAMPLE EQUIPMENT DATA
-- ============================================================
INSERT INTO `equipment` (`equipment_name`, `equipment_type`, `description`, `price_per_day`, `delivery_fee`, `service_fee`, `security_deposit`) VALUES
('Combine Harvester CH450', 'Harvester', 'High-performance combine harvester for wheat and rice', 5500, 300, 200, 5000),
('Rotavator RV200', 'Rotavator', 'Heavy-duty rotavator for soil preparation', 2500, 250, 150, 3000),
('Mahindra Tractor 575', 'Tractor', '45HP tractor suitable for all farming needs', 2200, 200, 100, 4000),
('Power Tiller PT100', 'Tiller', 'Compact power tiller for small farms', 1500, 150, 100, 2000),
('Seed Drill SD300', 'Seeder', 'Precision seed drill for uniform sowing', 1800, 200, 120, 2500);

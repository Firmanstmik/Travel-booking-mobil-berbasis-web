-- =====================================================
-- FIX DATABASE ERROR - Atlas Transport
-- Jalankan script ini di phpMyAdmin
-- =====================================================

-- Step 1: Drop database lama (yang bermasalah)
DROP DATABASE IF EXISTS `laravel_travel_new`;

-- Step 2: Buat database baru yang fresh
CREATE DATABASE `laravel_travel_new` 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

-- Step 3: Use database baru
USE `laravel_travel_new`;

-- SELESAI! Sekarang jalankan: php artisan migrate
-- =====================================================




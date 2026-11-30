-- ============================================================
-- Secure Contact Manager - Database Schema
-- SENG 494 - Assignment 1
--
-- Import this file using phpMyAdmin (Import tab) or the
-- MySQL command line:
--   mysql -u root -p < database.sql
--
-- Note: the admin account is NOT created here. Passwords must
-- be hashed with PHP password_hash(), so the first admin is
-- created by running:  php scripts/create_admin.php
-- ============================================================

CREATE DATABASE IF NOT EXISTS secure_contact_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE secure_contact_manager;

-- Main table required by the assignment
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- Single admin account used for login (no password stored in
-- clear text, only the hash produced by password_hash())
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

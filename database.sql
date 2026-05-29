CREATE DATABASE IF NOT EXISTS `uas_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `uas_db`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `users` (`username`, `password`, `role`) VALUES
('admin','$2y$10$lghm6QAvhPJ8XOg26vD5g.QYqz0YHHDz8zTW1UvBNImOewGf/WuRu','admin'),
('user','$2y$10$Mo2YvFHJmQ9YPrNIzKa5He7zgQ.4FDaC2bpyjNV1Bxbi3fSp7R6YK','user');

CREATE TABLE IF NOT EXISTS `reports` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `address` TEXT NOT NULL,
  `description` TEXT NOT NULL,
  `latitude` VARCHAR(50) NOT NULL,
  `longitude` VARCHAR(50) NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  `created_by` VARCHAR(100) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

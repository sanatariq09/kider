-- init SQL for slider_db (run in phpMyAdmin or Navicat)
CREATE DATABASE IF NOT EXISTS `slider_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `slider_db`;

CREATE TABLE IF NOT EXISTS `sliders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- demo admin (email: admin@gmail.com / password: 12345)
INSERT INTO admins (email, password) VALUES ('admin@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b');

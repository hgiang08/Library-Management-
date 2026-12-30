-- Cơ sở dữ liệu Hệ thống Quản lý Thư viện (Library Management)
CREATE DATABASE IF NOT EXISTS `library_management`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `library_management`;

-- 1. Bảng thể loại sách
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng sách
CREATE TABLE IF NOT EXISTS `books` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `publisher` VARCHAR(150) DEFAULT NULL,
  `publication_year` INT(11) DEFAULT NULL,
  `total_quantity` INT(11) DEFAULT 0,
  `available_quantity` INT(11) DEFAULT 0,
  `image` VARCHAR(255) DEFAULT 'default-book.png',
  `description` TEXT DEFAULT NULL,
  `status` ENUM('available', 'unavailable', 'hidden') DEFAULT 'available',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng người dùng (nhân viên & độc giả)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('staff', 'member') DEFAULT 'member',
  `status` ENUM('active', 'inactive', 'banned') DEFAULT 'active',
  `member_code` VARCHAR(20) DEFAULT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `registration_date` DATETIME DEFAULT CURRENT_TIMESTAMP(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `member_code` (`member_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng phiếu mượn
CREATE TABLE IF NOT EXISTS `loans` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `member_id` INT(11) NOT NULL,
  `processed_by` INT(11) DEFAULT NULL,
  `request_date` DATETIME DEFAULT CURRENT_TIMESTAMP(),
  `processed_date` DATETIME DEFAULT NULL,
  `borrow_date` DATETIME DEFAULT NULL,
  `due_date` DATETIME DEFAULT NULL,
  `status` ENUM('pending', 'borrowing', 'returned', 'overdue', 'rejected', 'cancelled') DEFAULT 'pending',
  `note` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `processed_by` (`processed_by`),
  CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`),
  CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng chi tiết sách trong phiếu mượn
CREATE TABLE IF NOT EXISTS `loan_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `loan_id` INT(11) NOT NULL,
  `book_id` INT(11) NOT NULL,
  `confirmed_by` INT(11) DEFAULT NULL,
  `return_date` DATETIME DEFAULT NULL,
  `status` ENUM('pending', 'borrowing', 'returned', 'lost', 'damaged', 'rejected', 'cancelled') DEFAULT 'pending',
  `fine_amount` INT(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `loan_id` (`loan_id`),
  KEY `book_id` (`book_id`),
  KEY `confirmed_by` (`confirmed_by`),
  CONSTRAINT `loan_items_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`),
  CONSTRAINT `loan_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  CONSTRAINT `loan_items_ibfk_3` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng yêu cầu trả sách
CREATE TABLE IF NOT EXISTS `return_requests` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `loan_item_id` INT(11) NOT NULL,
  `processed_by` INT(11) DEFAULT NULL,
  `request_date` DATETIME DEFAULT CURRENT_TIMESTAMP(),
  `processed_date` DATETIME DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `loan_item_id` (`loan_item_id`),
  KEY `processed_by` (`processed_by`),
  CONSTRAINT `return_requests_ibfk_1` FOREIGN KEY (`loan_item_id`) REFERENCES `loan_items` (`id`),
  CONSTRAINT `return_requests_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

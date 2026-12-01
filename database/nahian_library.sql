-- ==========================================================
-- Nahian Library Management System - Database Dump
-- Compatible with MySQL / MariaDB (phpMyAdmin)
-- Project: Nahian LMS
-- Export Date: 2026-11-07
-- ==========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nahian_library`
--
CREATE DATABASE IF NOT EXISTS `nahian_library` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nahian_library`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
-- (Passwords are bcrypt hashed: admin123, librarian123, student123)
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `student_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Nahian (Administrator)', 'admin@nahian.com', NOW(), '$2y$10$dye9oI5u7aA4rs5n7bwVfOsVU.aeODNpx7H/yyopYvLElQc8jYme6', 'admin', '01711000001', NULL, NULL, NOW(), NOW()),
(2, 'Rafiq Ahmed', 'librarian@nahian.com', NOW(), '$2y$10$CCfOopeVYW6n3HVofy3u8uUh8dCOpdtrQUimerJRh3LKq8QhBlbhy', 'librarian', '01711000002', NULL, NULL, NOW(), NOW()),
(3, 'Tanvir Hasan', 'student@nahian.com', NOW(), '$2y$10$3frpiGOTliKTu2XQQ4mHOuSI1FWiTVTrBiWbHupS48d5L7zp0tA5q', 'member', '01711000003', 'STU-2024-001', NULL, NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Computer Science & IT', 'Programming, algorithms, systems, software engineering, and AI.', NOW(), NOW()),
(2, 'Business & Management', 'Accounting, finance, organizational management, and marketing.', NOW(), NOW()),
(3, 'Electrical Engineering', 'Circuits, electronics, robotics, and communication systems.', NOW(), NOW()),
(4, 'Mathematics & Statistics', 'Calculus, discrete mathematics, linear algebra, and data science.', NOW(), NOW()),
(5, 'Literature & Fiction', 'Classic novels, modern fiction, poetry, and world drama.', NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `publisher` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publish_year` int(11) DEFAULT NULL,
  `total_copies` int(11) NOT NULL DEFAULT 1,
  `available_copies` int(11) NOT NULL DEFAULT 1,
  `rack_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_isbn_unique` (`isbn`),
  KEY `books_category_id_foreign` (`category_id`),
  CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `category_id`, `title`, `author`, `isbn`, `publisher`, `publish_year`, `total_copies`, `available_copies`, `rack_number`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', '978-0132350884', 'Prentice Hall', 2008, 5, 4, 'CS-01', 'Even bad code can function. But if code isn\'t clean, it can bring a development organization to its knees.', NOW(), NOW()),
(2, 1, 'Database System Concepts (7th Edition)', 'Abraham Silberschatz & Henry F. Korth', '978-0073523323', 'McGraw-Hill', 2019, 4, 4, 'CS-02', 'Database System Concepts presents fundamental concepts of database management.', NOW(), NOW()),
(3, 1, 'Introduction to Algorithms (CLRS)', 'Thomas H. Cormen, Charles E. Leiserson', '978-0262033848', 'MIT Press', 2009, 3, 3, 'CS-03', 'A comprehensive update of the leading algorithms text, covering sorting, trees, and graphs.', NOW(), NOW()),
(4, 1, 'Artificial Intelligence: A Modern Approach', 'Stuart Russell & Peter Norvig', '978-0136042594', 'Pearson', 2020, 4, 4, 'CS-04', 'The leading textbook in Artificial Intelligence used in over 1400 universities.', NOW(), NOW()),
(5, 2, 'Essentials of Management', 'Harold Koontz & Heinz Weihrich', '978-0070356078', 'McGraw-Hill', 2015, 6, 5, 'BUS-01', 'Classic textbook explaining core management functions and organizational leadership.', NOW(), NOW()),
(6, 4, 'Calculus: Early Transcendentals', 'James Stewart', '978-1285741550', 'Cengage Learning', 2015, 5, 5, 'MATH-01', 'Standard reference for calculus, integration, differentiation, and analytic geometry.', NOW(), NOW()),
(7, 3, 'Microelectronic Circuits', 'Adel S. Sedra & Kenneth C. Smith', '978-0199339136', 'Oxford University Press', 2014, 3, 3, 'EEE-01', 'Standard reference for modern analog and digital circuit design.', NOW(), NOW()),
(8, 5, 'To Kill a Mockingbird', 'Harper Lee', '978-0061120084', 'Harper Perennial', 1960, 4, 4, 'LIT-01', 'Pulitzer Prize-winning masterpiece exploring themes of morality, empathy, and justice.', NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_student_id_unique` (`student_id`),
  KEY `members_user_id_foreign` (`user_id`),
  CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `user_id`, `student_id`, `name`, `email`, `phone`, `department`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'STU-2024-001', 'Tanvir Hasan', 'student@nahian.com', '01711000003', 'Computer Science & Engineering', 'Mirpur-10, Dhaka', 'active', NOW(), NOW()),
(2, NULL, 'STU-2024-002', 'Ayesha Siddiqua', 'ayesha@example.com', '01811223344', 'Business Administration', 'Dhanmondi, Dhaka', 'active', NOW(), NOW()),
(3, NULL, 'STU-2024-003', 'Fahim Chowdhury', 'fahim@example.com', '01911334455', 'Electrical & Electronic Engineering', 'Uttara, Dhaka', 'active', NOW(), NOW()),
(4, NULL, 'STU-2024-004', 'Sadia Islam', 'sadia@example.com', '01611445566', 'Mathematics', 'Banani, Dhaka', 'active', NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `borrowings`
--

DROP TABLE IF EXISTS `borrowings`;
CREATE TABLE `borrowings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `issued_by` bigint(20) UNSIGNED DEFAULT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'issued',
  `fine_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `borrowings_book_id_foreign` (`book_id`),
  KEY `borrowings_member_id_foreign` (`member_id`),
  KEY `borrowings_issued_by_foreign` (`issued_by`),
  CONSTRAINT `borrowings_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `borrowings_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `borrowings_issued_by_foreign` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrowings`
--

INSERT INTO `borrowings` (`id`, `book_id`, `member_id`, `issued_by`, `issue_date`, `due_date`, `return_date`, `status`, `fine_amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 9 DAY), NULL, 'issued', 0.00, 'First issue of semester.', NOW(), NOW()),
(2, 5, 2, 2, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL, 'issued', 0.00, 'Reminder SMS sent to student.', NOW(), NOW()),
(3, 2, 3, 2, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 16 DAY), DATE_SUB(CURDATE(), INTERVAL 17 DAY), 'returned', 0.00, 'Returned on time in pristine condition.', NOW(), NOW()),
(4, 6, 4, 2, DATE_SUB(CURDATE(), INTERVAL 35 DAY), DATE_SUB(CURDATE(), INTERVAL 21 DAY), DATE_SUB(CURDATE(), INTERVAL 17 DAY), 'returned', 20.00, 'Returned 4 days late. Fine paid via bKash.', NOW(), NOW());

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `borrowing_id` bigint(20) UNSIGNED DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'late_fee',
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `payments_borrowing_id_foreign` (`borrowing_id`),
  KEY `payments_member_id_foreign` (`member_id`),
  CONSTRAINT `payments_borrowing_id_foreign` FOREIGN KEY (`borrowing_id`) REFERENCES `borrowings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `borrowing_id`, `member_id`, `amount`, `payment_date`, `payment_type`, `payment_method`, `transaction_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 4, 4, 20.00, DATE_SUB(CURDATE(), INTERVAL 17 DAY), 'late_fee', 'bkash', 'BK98372619', 'Late return fine for Calculus book.', NOW(), NOW()),
(2, NULL, 3, 15.00, DATE_SUB(CURDATE(), INTERVAL 30 DAY), 'membership', 'cash', NULL, 'Annual library member registration fee.', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


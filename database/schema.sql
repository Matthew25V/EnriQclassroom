-- =============================================================================
-- EnriKlassroom Database Schema
-- Compatible with MySQL 8.0+ and MariaDB 10.4+ (XAMPP Default)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `enriklassroom_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `enriklassroom_db`;

-- Disable foreign key checks during creation
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Roles Table
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `role_id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_name` VARCHAR(50) NOT NULL UNIQUE,
  `description` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Users Table
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_id` INT NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `grade_level` VARCHAR(20) DEFAULT NULL,
  `section` VARCHAR(50) DEFAULT NULL,
  `account_status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login_at` DATETIME DEFAULT NULL,
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX `idx_users_role_id` (`role_id`),
  INDEX `idx_users_email` (`email`),
  INDEX `idx_users_status` (`account_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Rate Limits Table
DROP TABLE IF EXISTS `rate_limits`;
CREATE TABLE `rate_limits` (
  `limit_id` INT AUTO_INCREMENT PRIMARY KEY,
  `ip_address` VARCHAR(45) NOT NULL,
  `endpoint` VARCHAR(80) NOT NULL,
  `request_count` INT NOT NULL DEFAULT 1,
  `window_start` INT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_ip_endpoint_window` (`ip_address`, `endpoint`, `window_start`),
  INDEX `idx_ip_endpoint` (`ip_address`, `endpoint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Learning Categories Table
DROP TABLE IF EXISTS `learning_categories`;
CREATE TABLE `learning_categories` (
  `category_id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_categories_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Learning Modules Table
DROP TABLE IF EXISTS `learning_modules`;
CREATE TABLE `learning_modules` (
  `module_id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `created_by_user_id` INT DEFAULT NULL,
  `title` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `description` TEXT NOT NULL,
  `learning_objectives` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `difficulty_level` ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL DEFAULT 'Beginner',
  `estimated_duration` VARCHAR(50) NOT NULL DEFAULT '15-20 mins',
  `publication_status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_modules_category` FOREIGN KEY (`category_id`) REFERENCES `learning_categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_modules_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_modules_category` (`category_id`),
  INDEX `idx_modules_slug` (`slug`),
  INDEX `idx_modules_status` (`publication_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Learning Sheets Table
DROP TABLE IF EXISTS `learning_sheets`;
CREATE TABLE `learning_sheets` (
  `sheet_id` INT AUTO_INCREMENT PRIMARY KEY,
  `uploaded_by_user_id` INT DEFAULT NULL,
  `category_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(100) NOT NULL,
  `file_size` INT NOT NULL,
  `publication_status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `uploaded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_sheets_user` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sheets_category` FOREIGN KEY (`category_id`) REFERENCES `learning_categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_sheets_category` (`category_id`),
  INDEX `idx_sheets_status` (`publication_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Hardware Components Table
DROP TABLE IF EXISTS `hardware_components`;
CREATE TABLE `hardware_components` (
  `component_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `specs_json` LONGTEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_hw_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Simulation Sessions Table
DROP TABLE IF EXISTS `simulation_sessions`;
CREATE TABLE `simulation_sessions` (
  `session_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `simulation_name` VARCHAR(100) NOT NULL DEFAULT 'BuildHub 3D',
  `mode` VARCHAR(50) NOT NULL DEFAULT 'Guided',
  `total_time_sec` INT NOT NULL DEFAULT 0,
  `error_count` INT NOT NULL DEFAULT 0,
  `accuracy_score` DECIMAL(5,2) NOT NULL DEFAULT 100.00,
  `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_sessions_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Quizzes Table
DROP TABLE IF EXISTS `quizzes`;
CREATE TABLE `quizzes` (
  `quiz_id` INT AUTO_INCREMENT PRIMARY KEY,
  `created_by_user_id` INT DEFAULT NULL,
  `category_id` INT NOT NULL,
  `module_id` INT DEFAULT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `passing_score` INT NOT NULL DEFAULT 70,
  `time_limit` INT NOT NULL DEFAULT 15,
  `publication_status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_quizzes_user` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_quizzes_category` FOREIGN KEY (`category_id`) REFERENCES `learning_categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quizzes_module` FOREIGN KEY (`module_id`) REFERENCES `learning_modules` (`module_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_quizzes_category` (`category_id`),
  INDEX `idx_quizzes_module` (`module_id`),
  INDEX `idx_quizzes_status` (`publication_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Quiz Questions Table
DROP TABLE IF EXISTS `quiz_questions`;
CREATE TABLE `quiz_questions` (
  `question_id` INT AUTO_INCREMENT PRIMARY KEY,
  `quiz_id` INT NOT NULL,
  `question_text` TEXT NOT NULL,
  `question_type` ENUM('multiple_choice', 'identification') NOT NULL DEFAULT 'multiple_choice',
  `options_json` LONGTEXT DEFAULT NULL,
  `correct_answer` TEXT NOT NULL,
  `explanation` TEXT NOT NULL,
  `points` INT NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  CONSTRAINT `fk_questions_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_questions_quiz` (`quiz_id`),
  INDEX `idx_questions_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Quiz Attempts Table
DROP TABLE IF EXISTS `quiz_attempts`;
CREATE TABLE `quiz_attempts` (
  `attempt_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `quiz_id` INT NOT NULL,
  `score` INT NOT NULL DEFAULT 0,
  `total_points` INT NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('in_progress', 'completed', 'abandoned') NOT NULL DEFAULT 'completed',
  `started_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` DATETIME DEFAULT NULL,
  CONSTRAINT `fk_attempts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_attempts_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_attempts_user` (`user_id`),
  INDEX `idx_attempts_quiz` (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Quiz Answers Table
DROP TABLE IF EXISTS `quiz_answers`;
CREATE TABLE `quiz_answers` (
  `answer_id` INT AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` INT NOT NULL,
  `question_id` INT NOT NULL,
  `submitted_answer` TEXT DEFAULT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `awarded_points` INT NOT NULL DEFAULT 0,
  CONSTRAINT `fk_answers_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`attempt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_answers_question` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`question_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_answers_attempt` (`attempt_id`),
  INDEX `idx_answers_question` (`question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Assessment Results Table
DROP TABLE IF EXISTS `assessment_results`;
CREATE TABLE `assessment_results` (
  `result_id` INT AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `quiz_id` INT NOT NULL,
  `score` INT NOT NULL,
  `total_questions` INT NOT NULL,
  `percentage` DECIMAL(5,2) NOT NULL,
  `status` ENUM('passed', 'failed') NOT NULL,
  `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_results_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`attempt_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_results_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_results_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_results_user` (`user_id`),
  INDEX `idx_results_quiz` (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Learning Recommendations Table
DROP TABLE IF EXISTS `learning_recommendations`;
CREATE TABLE `learning_recommendations` (
  `rec_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `module_id` INT DEFAULT NULL,
  `recommendation_text` TEXT NOT NULL,
  `recommendation_reason` TEXT NOT NULL,
  `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_recs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_recs_category` FOREIGN KEY (`category_id`) REFERENCES `learning_categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_recs_module` FOREIGN KEY (`module_id`) REFERENCES `learning_modules` (`module_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_recs_user` (`user_id`),
  INDEX `idx_recs_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Knowledge Library Table
DROP TABLE IF EXISTS `knowledge_library`;
CREATE TABLE `knowledge_library` (
  `resource_id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `resource_type` ENUM('article', 'guide', 'reference', 'cheatsheet') NOT NULL DEFAULT 'article',
  `link_or_content` LONGTEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_kl_category` (`category`),
  INDEX `idx_kl_type` (`resource_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Contact Inquiries Table
DROP TABLE IF EXISTS `contact_inquiries`;
CREATE TABLE `contact_inquiries` (
  `inquiry_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'read', 'resolved') NOT NULL DEFAULT 'new',
  `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_inquiries_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Audit Logs Table
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `log_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(80) DEFAULT NULL,
  `entity_id` INT DEFAULT NULL,
  `description` TEXT NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_audit_user` (`user_id`),
  INDEX `idx_audit_action` (`action`),
  INDEX `idx_audit_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. ICT Literacy Module Progress Table
DROP TABLE IF EXISTS `ict_module_progress`;
CREATE TABLE `ict_module_progress` (
  `progress_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `module_key` ENUM('word-processing', 'database-applications', 'web-designing') NOT NULL,
  `status` ENUM('not_started', 'in_progress', 'completed') NOT NULL DEFAULT 'not_started',
  `diagnostic_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `diagnostic_score` INT NOT NULL DEFAULT 0,
  `diagnostic_total` INT NOT NULL DEFAULT 0,
  `lessons_completed_json` LONGTEXT DEFAULT NULL,
  `activity_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `activity_score` INT NOT NULL DEFAULT 0,
  `activity_state_json` LONGTEXT DEFAULT NULL,
  `assessment_passed` TINYINT(1) NOT NULL DEFAULT 0,
  `best_assessment_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `started_at` DATETIME DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_ict_user_module` (`user_id`, `module_key`),
  CONSTRAINT `fk_ict_progress_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_ict_progress_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. ICT Diagnostic Knowledge Check Attempts Table
DROP TABLE IF EXISTS `ict_diagnostic_attempts`;
CREATE TABLE `ict_diagnostic_attempts` (
  `diagnostic_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `module_key` ENUM('word-processing', 'database-applications', 'web-designing') NOT NULL,
  `familiarity_level` ENUM('Beginner', 'Developing', 'Confident') NOT NULL DEFAULT 'Beginner',
  `score` INT NOT NULL DEFAULT 0,
  `total_questions` INT NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `answers_json` LONGTEXT DEFAULT NULL,
  `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ict_diag_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_diag_user_mod` (`user_id`, `module_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. ICT Hands-On Activity Submissions Table
DROP TABLE IF EXISTS `ict_activity_submissions`;
CREATE TABLE `ict_activity_submissions` (
  `submission_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `module_key` ENUM('word-processing', 'database-applications', 'web-designing') NOT NULL,
  `tasks_completed` INT NOT NULL DEFAULT 0,
  `total_tasks` INT NOT NULL DEFAULT 0,
  `score_percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `submission_json` LONGTEXT DEFAULT NULL,
  `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ict_act_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_act_user_mod` (`user_id`, `module_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. ICT Module Assessment Attempts Table
DROP TABLE IF EXISTS `ict_assessment_attempts`;
CREATE TABLE `ict_assessment_attempts` (
  `attempt_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `module_key` ENUM('word-processing', 'database-applications', 'web-designing') NOT NULL,
  `score` INT NOT NULL DEFAULT 0,
  `total_questions` INT NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `passing_score` INT NOT NULL DEFAULT 70,
  `status` ENUM('passed', 'needs_review') NOT NULL DEFAULT 'needs_review',
  `answers_json` LONGTEXT DEFAULT NULL,
  `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ict_assess_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_ict_assess_user_mod` (`user_id`, `module_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;


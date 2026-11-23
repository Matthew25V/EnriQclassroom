-- =============================================================================
-- Migration 001: ICT Literacy Learning Hub Tables
-- Compatible with MySQL 8.0+ and MariaDB 10.4+
-- =============================================================================

-- 18. ICT Literacy Module Progress Table
CREATE TABLE IF NOT EXISTS `ict_module_progress` (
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
CREATE TABLE IF NOT EXISTS `ict_diagnostic_attempts` (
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
CREATE TABLE IF NOT EXISTS `ict_activity_submissions` (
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
CREATE TABLE IF NOT EXISTS `ict_assessment_attempts` (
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

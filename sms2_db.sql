-- =====================================================
-- School Management System 2 Database
-- Converted from MERN to PHP/MySQL
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Create and use database
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `sms2_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `sms2_db`;

-- --------------------------------------------------------
-- Table: admin
-- --------------------------------------------------------
CREATE TABLE `admin` (
  `admin_id`    INT(11) NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(127) NOT NULL,
  `email`       VARCHAR(255) NOT NULL,
  `password`    VARCHAR(255) NOT NULL,
  `school_name` VARCHAR(127) NOT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `school_name` (`school_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: classes  (maps to MERN sclass)
-- --------------------------------------------------------
CREATE TABLE `classes` (
  `class_id`   INT(11) NOT NULL AUTO_INCREMENT,
  `class_name` VARCHAR(127) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`class_id`),
  KEY `fk_class_admin` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: subjects
-- --------------------------------------------------------
CREATE TABLE `subjects` (
  `subject_id` INT(11) NOT NULL AUTO_INCREMENT,
  `sub_name`   VARCHAR(127) NOT NULL,
  `sub_code`   VARCHAR(31) NOT NULL,
  `sessions`   INT(11) NOT NULL DEFAULT 1,
  `class_id`   INT(11) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `teacher_id` INT(11) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`subject_id`),
  KEY `fk_subject_class` (`class_id`),
  KEY `fk_subject_admin` (`admin_id`),
  KEY `fk_subject_teacher` (`teacher_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: teachers
-- --------------------------------------------------------
CREATE TABLE `teachers` (
  `teacher_id` INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(127) NOT NULL,
  `email`      VARCHAR(255) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `class_id`   INT(11) DEFAULT NULL,
  `subject_id` INT(11) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`teacher_id`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_teacher_admin` (`admin_id`),
  KEY `fk_teacher_class` (`class_id`),
  KEY `fk_teacher_subject` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: students
-- --------------------------------------------------------
CREATE TABLE `students` (
  `student_id` INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(127) NOT NULL,
  `roll_num`   INT(11) NOT NULL,
  `email`      VARCHAR(255) DEFAULT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `class_id`   INT(11) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_id`),
  KEY `fk_student_class` (`class_id`),
  KEY `fk_student_admin` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: notices
-- --------------------------------------------------------
CREATE TABLE `notices` (
  `notice_id` INT(11) NOT NULL AUTO_INCREMENT,
  `title`     VARCHAR(255) NOT NULL,
  `details`   TEXT NOT NULL,
  `date`      DATE NOT NULL,
  `admin_id`  INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notice_id`),
  KEY `fk_notice_admin` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: complaints
-- --------------------------------------------------------
CREATE TABLE `complaints` (
  `complaint_id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id`   INT(11) NOT NULL,
  `complaint`    TEXT NOT NULL,
  `date`         DATE NOT NULL,
  `admin_id`     INT(11) NOT NULL,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`complaint_id`),
  KEY `fk_complaint_student` (`student_id`),
  KEY `fk_complaint_admin` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: exam_results
-- --------------------------------------------------------
CREATE TABLE `exam_results` (
  `id`              INT(11) NOT NULL AUTO_INCREMENT,
  `student_id`      INT(11) NOT NULL,
  `subject_id`      INT(11) NOT NULL,
  `marks_obtained`  DECIMAL(6,2) NOT NULL DEFAULT 0,
  `admin_id`        INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_result` (`student_id`, `subject_id`),
  KEY `fk_result_student` (`student_id`),
  KEY `fk_result_subject` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: student_attendance
-- --------------------------------------------------------
CREATE TABLE `student_attendance` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `subject_id` INT(11) NOT NULL,
  `date`       DATE NOT NULL,
  `status`     ENUM('Present','Absent') NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`student_id`, `subject_id`, `date`),
  KEY `fk_att_student` (`student_id`),
  KEY `fk_att_subject` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Foreign Keys
-- ============================================================
ALTER TABLE `classes`
  ADD CONSTRAINT `fk_class_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE;

ALTER TABLE `subjects`
  ADD CONSTRAINT `fk_subject_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_subject_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE;

ALTER TABLE `teachers`
  ADD CONSTRAINT `fk_teacher_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE;

ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_student_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE;

ALTER TABLE `notices`
  ADD CONSTRAINT `fk_notice_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE;

ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_complaint_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_complaint_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE;

ALTER TABLE `exam_results`
  ADD CONSTRAINT `fk_result_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_result_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE;

ALTER TABLE `student_attendance`
  ADD CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_att_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE;

-- ============================================================
-- Seed Data
-- ============================================================
INSERT INTO `admin` (`name`, `email`, `password`, `school_name`) VALUES
('Admin User', 'admin@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sunrise Academy');
-- Current password: password
-- To use Admin@123 instead, run hash_password.php to generate the hash and update the database

-- Classes
INSERT INTO `classes` (`class_name`, `admin_id`) VALUES
('Class 1A', 1), ('Class 2B', 1), ('Class 3C', 1);

-- Subjects
INSERT INTO `subjects` (`sub_name`, `sub_code`, `sessions`, `class_id`, `admin_id`) VALUES
('Mathematics', 'MATH-01', 30, 1, 1),
('English', 'ENG-01', 25, 1, 1),
('Science', 'SCI-01', 20, 1, 1),
('History', 'HIST-01', 15, 2, 1),
('Geography', 'GEO-01', 15, 2, 1),
('Physics', 'PHY-01', 25, 3, 1),
('Chemistry', 'CHEM-01', 25, 3, 1);

-- Teachers (password: Teacher@123)
INSERT INTO `teachers` (`name`, `email`, `password`, `admin_id`, `class_id`, `subject_id`) VALUES
('John Smith', 'john.smith@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, 1),
('Mary Johnson', 'mary.j@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 2, 4),
('Robert Lee', 'robert.l@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 3, 6);

-- Update subjects with teachers
UPDATE `subjects` SET `teacher_id` = 1 WHERE `subject_id` IN (1, 2, 3);
UPDATE `subjects` SET `teacher_id` = 2 WHERE `subject_id` IN (4, 5);
UPDATE `subjects` SET `teacher_id` = 3 WHERE `subject_id` IN (6, 7);

-- Students (password: Student@123)
INSERT INTO `students` (`name`, `roll_num`, `email`, `password`, `class_id`, `admin_id`) VALUES
('Alice Brown', 1, 'alice@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1),
('Bob Wilson', 2, 'bob@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1),
('Carol Davis', 1, 'carol@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1),
('David Miller', 2, 'david@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1),
('Eva Garcia', 1, 'eva@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1);

-- Notices
INSERT INTO `notices` (`title`, `details`, `date`, `admin_id`) VALUES
('School Annual Day', 'Annual day celebrations will be held on July 15th. All students and parents are invited.', CURDATE(), 1),
('Exam Schedule Released', 'Mid-term examination schedule has been released. Please check with your class teacher for details.', CURDATE(), 1);

-- Sample exam results
INSERT INTO `exam_results` (`student_id`, `subject_id`, `marks_obtained`, `admin_id`) VALUES
(1, 1, 85.00, 1), (1, 2, 78.00, 1), (1, 3, 92.00, 1),
(2, 1, 70.00, 1), (2, 2, 65.00, 1), (2, 3, 80.00, 1);

-- Sample attendance
INSERT INTO `student_attendance` (`student_id`, `subject_id`, `date`, `status`, `admin_id`) VALUES
(1, 1, CURDATE(), 'Present', 1),
(1, 2, CURDATE(), 'Present', 1),
(2, 1, CURDATE(), 'Absent', 1),
(2, 2, CURDATE(), 'Present', 1);

COMMIT;

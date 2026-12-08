-- ==============================================================================
-- Elbildad Services Ltd - cPanel Database Migration & Table Commands
-- Run this script in phpMyAdmin -> SQL tab (or via mysql CLI) on cPanel
-- ==============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tasks Table (Task Board, Scheduled Talks, Live Call Timer)
CREATE TABLE IF NOT EXISTS `tasks` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` TEXT COLLATE utf8mb4_unicode_ci NULL,
  `type` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `status` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `priority` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `user_id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `assigned_to` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rfq_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_at` TIMESTAMP NULL DEFAULT NULL,
  `reminder_at` TIMESTAMP NULL DEFAULT NULL,
  `reminder_sent_at` TIMESTAMP NULL DEFAULT NULL,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `completed_by` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration_minutes` INT NULL DEFAULT 0,
  `timing_started_at` TIMESTAMP NULL DEFAULT NULL,
  `notes` TEXT COLLATE utf8mb4_unicode_ci NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tasks_user_id_foreign` (`user_id`),
  KEY `tasks_assigned_to_foreign` (`assigned_to`),
  KEY `tasks_rfq_id_foreign` (`rfq_id`),
  KEY `tasks_completed_by_foreign` (`completed_by`),
  CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_completed_by_foreign` FOREIGN KEY (`completed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_rfq_id_foreign` FOREIGN KEY (`rfq_id`) REFERENCES `rfqs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Expenses Table (Expense Management for Purchase, Shipment, Running Cost, Agent Salary)
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expense_number` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` ENUM('purchase','shipment','running_shipment','running_cost','salary','operational') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'purchase',
  `title` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` DECIMAL(15, 2) NOT NULL,
  `currency` VARCHAR(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NGN',
  `rfq_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_number` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_method` VARCHAR(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agent_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary_period` VARCHAR(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` TEXT COLLATE utf8mb4_unicode_ci NULL,
  `expense_date` DATE NOT NULL,
  `payment_method` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bank_transfer',
  `receipt_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` ENUM('paid','pending','approved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
  `recorded_by` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expenses_expense_number_unique` (`expense_number`),
  KEY `expenses_recorded_by_foreign` (`recorded_by`),
  KEY `expenses_category_index` (`category`),
  KEY `expenses_expense_date_index` (`expense_date`),
  KEY `expenses_rfq_id_index` (`rfq_id`),
  KEY `expenses_agent_id_index` (`agent_id`),
  CONSTRAINT `expenses_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_rfq_id_foreign` FOREIGN KEY (`rfq_id`) REFERENCES `rfqs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Agent Notification Settings Table (Admin configurable inactivity threshold, login/logout chimes)
CREATE TABLE IF NOT EXISTS `agent_notification_settings` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notify_on_login` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_logout` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_on_inactivity` TINYINT(1) NOT NULL DEFAULT 1,
  `inactivity_hours` INT UNSIGNED NOT NULL DEFAULT 24,
  `exclude_weekends` TINYINT(1) NOT NULL DEFAULT 1,
  `sound_chime` TINYINT(1) NOT NULL DEFAULT 1,
  `monitored_agents` JSON DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agent_notification_settings_admin_id_unique` (`admin_id`),
  CONSTRAINT `agent_notification_settings_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Agent Activity Logs Table (Audit trail of logins and logouts)
CREATE TABLE IF NOT EXISTS `agent_activity_logs` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agent_id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event` ENUM('login','logout') COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` VARCHAR(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` TEXT COLLATE utf8mb4_unicode_ci NULL,
  `occurred_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agent_activity_logs_agent_id_event_index` (`agent_id`, `event`),
  KEY `agent_activity_logs_occurred_at_index` (`occurred_at`),
  CONSTRAINT `agent_activity_logs_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Notifications Table (Ensure table exists and notifiable_id supports UUID 36 chars)
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` VARCHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` TEXT COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`, `notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Modify existing notifications table notifiable_id if already present as integer
ALTER TABLE `notifications` MODIFY `notifiable_id` VARCHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL;

-- 6. Visa Applications Table (China Visa Application & Travel History)
CREATE TABLE IF NOT EXISTS `visa_applications` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` DATE DEFAULT NULL,
  `nationality` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_address` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_address` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `residential_address` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_number` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_issue_date` DATE DEFAULT NULL,
  `passport_expiry_date` DATE NOT NULL,
  `country_of_issuance` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_data_page_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_photo_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visited_china_before` TINYINT(1) NOT NULL DEFAULT 0,
  `most_recent_china_visit` DATE DEFAULT NULL,
  `visits_in_last_5_years` INT DEFAULT 0,
  `previous_china_visits_dates` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `traveled_other_countries` TINYINT(1) NOT NULL DEFAULT 0,
  `list_countries_visited` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attended_trade_fairs` TINYINT(1) NOT NULL DEFAULT 0,
  `preferred_visa_type` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose_of_visit` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `intended_arrival_date` DATE DEFAULT NULL,
  `intended_departure_date` DATE DEFAULT NULL,
  `cities_to_visit` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `has_previous_chinese_visas` TINYINT(1) NOT NULL DEFAULT 0,
  `previous_visa_pages_paths` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invitation_letter_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `assigned_agent_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visa_applications_assigned_agent_id_foreign` (`assigned_agent_id`),
  CONSTRAINT `visa_applications_assigned_agent_id_foreign` FOREIGN KEY (`assigned_agent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Transactions Table (Zainpay Online & Card Transactions)
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rfq_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `currency` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NGN',
  `status` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `gateway` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'zainpay',
  `metadata` JSON DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_reference_unique` (`reference`),
  KEY `transactions_user_id_foreign` (`user_id`),
  KEY `transactions_rfq_id_foreign` (`rfq_id`),
  CONSTRAINT `transactions_rfq_id_foreign` FOREIGN KEY (`rfq_id`) REFERENCES `rfqs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Users activity tracking fields (if not already added)
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `last_login_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `avg_response_time` INT NULL DEFAULT NULL COMMENT 'in minutes';

-- 9. Sourcing Companies contact fields (if not already added)
ALTER TABLE `sourcing_companies` ADD COLUMN IF NOT EXISTS `email` VARCHAR(255) NULL AFTER `website`;
ALTER TABLE `sourcing_companies` ADD COLUMN IF NOT EXISTS `phone` VARCHAR(255) NULL AFTER `email`;

-- 10. Update expenses category to include running_cost and migrate existing running_shipment records
ALTER TABLE `expenses` MODIFY COLUMN `category` ENUM('purchase', 'shipment', 'running_shipment', 'running_cost', 'salary', 'operational') NOT NULL DEFAULT 'purchase';
UPDATE `expenses` SET `category` = 'running_cost' WHERE `category` = 'running_shipment';

-- 11. Add Sourcing and Supplier details to invoices table
ALTER TABLE `invoices` ADD COLUMN IF NOT EXISTS `sourcing_company_id` CHAR(36) COLLATE utf8mb4_unicode_ci NULL AFTER `rfq_id`;
ALTER TABLE `invoices` ADD COLUMN IF NOT EXISTS `supplier_name` VARCHAR(255) NULL AFTER `sourcing_company_id`;
ALTER TABLE `invoices` ADD COLUMN IF NOT EXISTS `supplier_contact` VARCHAR(255) NULL AFTER `supplier_name`;
ALTER TABLE `invoices` ADD COLUMN IF NOT EXISTS `supplier_location` VARCHAR(255) NULL AFTER `supplier_contact`;
ALTER TABLE `invoices` ADD COLUMN IF NOT EXISTS `supplier_url` TEXT NULL AFTER `supplier_location`;
ALTER TABLE `invoices` ADD COLUMN IF NOT EXISTS `sourcing_notes` TEXT NULL AFTER `supplier_url`;

-- 12. Complete Menu & Action Permissions Table Seeding
INSERT IGNORE INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(UUID(), 'menu_dashboard', 'web', NOW(), NOW()),
(UUID(), 'menu_tasks', 'web', NOW(), NOW()),
(UUID(), 'menu_new_sourcing_request', 'web', NOW(), NOW()),
(UUID(), 'menu_new_visa_application', 'web', NOW(), NOW()),
(UUID(), 'menu_my_payments', 'web', NOW(), NOW()),
(UUID(), 'menu_users', 'web', NOW(), NOW()),
(UUID(), 'menu_rfqs', 'web', NOW(), NOW()),
(UUID(), 'menu_sourcing_companies', 'web', NOW(), NOW()),
(UUID(), 'menu_transactions', 'web', NOW(), NOW()),
(UUID(), 'menu_categories', 'web', NOW(), NOW()),
(UUID(), 'menu_contact_messages', 'web', NOW(), NOW()),
(UUID(), 'menu_send_mail', 'web', NOW(), NOW()),
(UUID(), 'menu_agent_activity', 'web', NOW(), NOW()),
(UUID(), 'menu_roles_permissions', 'web', NOW(), NOW()),
(UUID(), 'menu_invoices', 'web', NOW(), NOW()),
(UUID(), 'menu_estimates', 'web', NOW(), NOW()),
(UUID(), 'menu_items', 'web', NOW(), NOW()),
(UUID(), 'menu_expenses', 'web', NOW(), NOW()),
(UUID(), 'menu_reports', 'web', NOW(), NOW()),
(UUID(), 'menu_visa_services', 'web', NOW(), NOW()),
(UUID(), 'menu_profile', 'web', NOW(), NOW()),
(UUID(), 'view_rfqs', 'web', NOW(), NOW()),
(UUID(), 'create_rfqs', 'web', NOW(), NOW()),
(UUID(), 'edit_rfqs', 'web', NOW(), NOW()),
(UUID(), 'assign_rfqs', 'web', NOW(), NOW()),
(UUID(), 'delete_rfqs', 'web', NOW(), NOW()),
(UUID(), 'verify_rfq_payment', 'web', NOW(), NOW()),
(UUID(), 'view_users', 'web', NOW(), NOW()),
(UUID(), 'create_users', 'web', NOW(), NOW()),
(UUID(), 'edit_users', 'web', NOW(), NOW()),
(UUID(), 'delete_users', 'web', NOW(), NOW()),
(UUID(), 'manage_users', 'web', NOW(), NOW()),
(UUID(), 'manage_roles', 'web', NOW(), NOW()),
(UUID(), 'manage_permissions', 'web', NOW(), NOW()),
(UUID(), 'view_invoices', 'web', NOW(), NOW()),
(UUID(), 'create_invoices', 'web', NOW(), NOW()),
(UUID(), 'edit_invoices', 'web', NOW(), NOW()),
(UUID(), 'delete_invoices', 'web', NOW(), NOW()),
(UUID(), 'send_invoices', 'web', NOW(), NOW()),
(UUID(), 'record_invoice_payments', 'web', NOW(), NOW()),
(UUID(), 'view_estimates', 'web', NOW(), NOW()),
(UUID(), 'create_estimates', 'web', NOW(), NOW()),
(UUID(), 'edit_estimates', 'web', NOW(), NOW()),
(UUID(), 'delete_estimates', 'web', NOW(), NOW()),
(UUID(), 'send_estimates', 'web', NOW(), NOW()),
(UUID(), 'view_items', 'web', NOW(), NOW()),
(UUID(), 'manage_items', 'web', NOW(), NOW()),
(UUID(), 'view_expenses', 'web', NOW(), NOW()),
(UUID(), 'create_expenses', 'web', NOW(), NOW()),
(UUID(), 'edit_expenses', 'web', NOW(), NOW()),
(UUID(), 'delete_expenses', 'web', NOW(), NOW()),
(UUID(), 'export_expenses', 'web', NOW(), NOW()),
(UUID(), 'view_reports', 'web', NOW(), NOW()),
(UUID(), 'view_tasks', 'web', NOW(), NOW()),
(UUID(), 'create_tasks', 'web', NOW(), NOW()),
(UUID(), 'edit_tasks', 'web', NOW(), NOW()),
(UUID(), 'delete_tasks', 'web', NOW(), NOW()),
(UUID(), 'manage_sourcing_companies', 'web', NOW(), NOW()),
(UUID(), 'manage_categories', 'web', NOW(), NOW()),
(UUID(), 'manage_contact_messages', 'web', NOW(), NOW()),
(UUID(), 'send_mail', 'web', NOW(), NOW()),
(UUID(), 'view_agent_activity', 'web', NOW(), NOW()),
(UUID(), 'view_transactions', 'web', NOW(), NOW()),
(UUID(), 'view_dashboard', 'web', NOW(), NOW()),
(UUID(), 'manage_visa_applications', 'web', NOW(), NOW());

-- 13. Ensure Accountant Role Exists
INSERT IGNORE INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(UUID(), 'accountant', 'web', NOW(), NOW());

-- Grant financial and management permissions to Accountant role
INSERT IGNORE INTO `role_has_permissions` (`permission_id`, `role_id`)
SELECT p.id, r.id FROM `permissions` p
CROSS JOIN `roles` r
WHERE r.name = 'accountant'
AND p.name IN (
  'menu_dashboard', 'menu_transactions', 'menu_invoices', 'menu_estimates', 'menu_items',
  'menu_expenses', 'menu_reports', 'menu_profile', 'view_dashboard', 'view_transactions',
  'view_invoices', 'create_invoices', 'edit_invoices', 'send_invoices', 'record_invoice_payments',
  'view_estimates', 'create_estimates', 'edit_estimates', 'send_estimates', 'view_items',
  'manage_items', 'view_expenses', 'create_expenses', 'edit_expenses', 'export_expenses', 'view_reports'
);

-- 14. Scholarship Applications Table (China Scholarship Programme & 12-Stage Journey)
CREATE TABLE IF NOT EXISTS `scholarship_applications` (
  `id` CHAR(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `application_no` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tracking_token` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` DATE DEFAULT NULL,
  `gender` VARCHAR(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nigerian',
  `residential_address` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_number` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_expiry_date` DATE DEFAULT NULL,
  `academic_level` VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desired_field_of_study` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `preferred_language` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'English',
  `previous_institution` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_course` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `graduation_year` VARCHAR(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gpa_or_grade` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scholarship_category_interest` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_universities` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_cities` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_data_page_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_certificate_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_transcript_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cv_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `study_plan_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `study_plan_text` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_photo_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recommendation_letters_paths` JSON DEFAULT NULL,
  `physical_exam_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intro_video_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intro_video_url` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stage` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `status` VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'online_registration',
  `initial_fee_status` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `initial_fee_amount` DECIMAL(10, 2) NOT NULL DEFAULT 200.00,
  `initial_fee_paid_at` TIMESTAMP NULL DEFAULT NULL,
  `commitment_deposit_status` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `commitment_deposit_amount` DECIMAL(10, 2) NOT NULL DEFAULT 250.00,
  `commitment_deposit_paid_at` TIMESTAMP NULL DEFAULT NULL,
  `final_fee_status` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `final_fee_amount` DECIMAL(10, 2) NOT NULL DEFAULT 850.00,
  `final_fee_paid_at` TIMESTAMP NULL DEFAULT NULL,
  `assigned_agent_id` CHAR(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selected_universities` JSON DEFAULT NULL,
  `admission_document_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jw202_document_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `internal_notes` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agent_notes_to_student` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `scholarship_app_no_unique` (`application_no`),
  UNIQUE KEY `scholarship_tracking_token_unique` (`tracking_token`),
  KEY `scholarship_user_id_foreign` (`user_id`),
  KEY `scholarship_agent_id_foreign` (`assigned_agent_id`),
  KEY `scholarship_stage_idx` (`stage`),
  KEY `scholarship_status_idx` (`status`),
  CONSTRAINT `scholarship_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `scholarship_agent_id_foreign` FOREIGN KEY (`assigned_agent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Add scholarship_application_id to Transactions Table
ALTER TABLE `transactions`
  ADD COLUMN IF NOT EXISTS `scholarship_application_id` CHAR(36) COLLATE utf8mb4_unicode_ci NULL AFTER `rfq_id`,
  ADD CONSTRAINT `transactions_scholarship_foreign` FOREIGN KEY (`scholarship_application_id`) REFERENCES `scholarship_applications` (`id`) ON DELETE SET NULL;

-- 16. Seed Scholarship Permissions
INSERT IGNORE INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(UUID(), 'menu_scholarships', 'web', NOW(), NOW()),
(UUID(), 'view_scholarships', 'web', NOW(), NOW()),
(UUID(), 'manage_scholarships', 'web', NOW(), NOW()),
(UUID(), 'edit_scholarships', 'web', NOW(), NOW()),
(UUID(), 'manage_scholarship_status', 'web', NOW(), NOW()),
(UUID(), 'assign_scholarships', 'web', NOW(), NOW()),
(UUID(), 'delete_scholarships', 'web', NOW(), NOW());

-- 17. Ensure Scholar Agent Role Exists
INSERT IGNORE INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(UUID(), 'scholar_agent', 'web', NOW(), NOW());

-- Grant scholarship permissions to Scholar Agent role
INSERT IGNORE INTO `role_has_permissions` (`permission_id`, `role_id`)
SELECT p.id, r.id FROM `permissions` p
CROSS JOIN `roles` r
WHERE r.name = 'scholar_agent'
AND p.name IN (
  'menu_dashboard', 'menu_scholarships', 'menu_tasks', 'menu_profile',
  'view_dashboard', 'view_scholarships', 'manage_scholarships', 'edit_scholarships',
  'manage_scholarship_status', 'view_tasks', 'create_tasks', 'edit_tasks'
);

-- Grant all permissions to super roles (admin, owner, super_admin)
INSERT IGNORE INTO `role_has_permissions` (`permission_id`, `role_id`)
SELECT p.id, r.id FROM `permissions` p
CROSS JOIN `roles` r
WHERE r.name IN ('admin', 'owner', 'super_admin');

-- 18. Default Scholar Agent User Account (Email: scholar_agent@elbildad.ng, Password: password)
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password`, `email_verified_at`, `created_at`, `updated_at`)
VALUES ('01a1d545-92a5-73ed-9f51-b861bd70bee7', 'Scholarship Agent', 'scholar_agent@elbildad.ng', '$2y$12$UVi5c7OPW4wEyBBnzuApKuXS4Bd3Dks63vC5J5Ov/W2ILC4ldk6mK', NOW(), NOW(), NOW());

INSERT IGNORE INTO `model_has_roles` (`role_id`, `model_type`, `model_id`)
SELECT r.id, 'App\\Models\\User', u.id
FROM `roles` r
JOIN `users` u ON u.email = 'scholar_agent@elbildad.ng'
WHERE r.name = 'scholar_agent';

-- 19. Sample Seed Data for 5 Nigerian Scholarship Students (Degree & Master's)
INSERT IGNORE INTO `scholarship_applications` (
  `id`, `application_no`, `tracking_token`, `full_name`, `email`, `phone`, `whatsapp`, `dob`, `gender`,
  `nationality`, `residential_address`, `passport_number`, `passport_expiry_date`, `academic_level`,
  `desired_field_of_study`, `preferred_language`, `previous_institution`, `previous_course`,
  `graduation_year`, `gpa_or_grade`, `scholarship_category_interest`, `preferred_universities`,
  `preferred_cities`, `stage`, `status`, `initial_fee_status`, `initial_fee_amount`, `initial_fee_paid_at`,
  `commitment_deposit_status`, `commitment_deposit_amount`, `commitment_deposit_paid_at`,
  `final_fee_status`, `final_fee_amount`, `assigned_agent_id`, `selected_universities`,
  `internal_notes`, `agent_notes_to_student`, `created_at`, `updated_at`
) VALUES
(
  UUID(), 'SCH-2026-1001', 'tok_chinedu_okafor_2026', 'Chinedu Emeka Okafor', 'chinedu.okafor@example.ng',
  '+2348031234567', '+2348031234567', '2005-06-15', 'Male', 'Nigerian',
  '14 Allen Avenue, Ikeja, Lagos State', 'A10982341', '2030-08-20', 'undergraduate',
  'Computer Science & Artificial Intelligence', 'English', 'King\'s College Lagos', 'Pure Sciences',
  '2024', 'WASSCE: 7 Distinctions (A1 Math, A1 F/Math, A1 Physics)', 'Full Scholarship (CSC / Chinese Government)',
  'Tsinghua, Zhejiang, or Harbin Institute of Technology', 'Beijing, Hangzhou, Harbin',
  5, 'university_selection', 'paid', 200.00, NOW(), 'paid', 250.00, NOW(), 'unpaid', 850.00,
  '01a1d545-92a5-73ed-9f51-b861bd70bee7', '["Tsinghua University (Beijing)", "Zhejiang University (Hangzhou)", "Harbin Institute of Technology (Harbin)"]',
  'Exceptional WASSCE results. Strong candidate for CSC full tuition + stipend.', 'Shortlisted 4 premier science & tech universities.', NOW(), NOW()
),
(
  UUID(), 'SCH-2026-1002', 'tok_amina_bello_2026', 'Amina Zainab Bello', 'amina.bello@example.ng',
  '+2348129876543', '+2348129876543', '1999-11-24', 'Female', 'Nigerian',
  'Plot 45, 1st Avenue, Gwarinpa, Abuja FCT', 'A12456789', '2029-04-10', 'postgraduate_masters',
  'Public Health & Global Health Epidemiology (M.Sc)', 'English', 'Ahmadu Bello University (ABU Zaria)', 'Biochemistry',
  '2023', 'First Class Honours (CGPA: 4.82 / 5.00)', 'Full Scholarship (CSC / Chinese Government)',
  'Fudan University, Peking University Health Science Center', 'Shanghai, Beijing',
  8, 'interview_scheduled', 'paid', 200.00, NOW(), 'paid', 250.00, NOW(), 'unpaid', 850.00,
  '01a1d545-92a5-73ed-9f51-b861bd70bee7', '["Fudan University (Shanghai Medical College)", "Peking University Health Science Center"]',
  'Faculty interview scheduled with School of Public Health at Fudan University.', 'Your mock interview is scheduled for Thursday.', NOW(), NOW()
),
(
  UUID(), 'SCH-2026-1003', 'tok_tunde_adeleke_2026', 'Tunde Babatunde Adeleke', 'tunde.adeleke@example.ng',
  '+2348055551234', '+2348055551234', '2004-03-08', 'Male', 'Nigerian',
  'Ring Road, Bodija, Ibadan, Oyo State', 'A14567890', '2031-01-15', 'undergraduate',
  'Mechanical & Mechatronics Engineering (B.Eng)', 'English', 'Federal Government College Odogbolu', 'Sciences',
  '2023', 'WASSCE: 6 Distinctions, 2 Credits', 'University Presidential Scholarship',
  'Wuhan University of Technology, Jiangsu University', 'Wuhan, Nanjing',
  2, 'initial_payment_pending', 'unpaid', 100000.00, NULL, 'unpaid', 250.00, NULL, 'unpaid', 850.00,
  '01a1d545-92a5-73ed-9f51-b861bd70bee7', NULL,
  'Awaiting initial ₦100,000 processing fee.', 'Please complete your initial application processing fee of ₦100,000 via checkout.', NOW(), NOW()
),
(
  UUID(), 'SCH-2026-1004', 'tok_fatima_danbatta_2026', 'Fatima Usman Danbatta', 'fatima.danbatta@example.ng',
  '+2348067890123', '+2348067890123', '1998-09-19', 'Female', 'Nigerian',
  'Nassarawa GRA, Kano Municipal, Kano State', 'A15678901', '2028-12-05', 'postgraduate_masters',
  'International Business & Cross-Border Logistics (MBA)', 'English', 'Bayero University Kano (BUK)', 'Economics',
  '2021', 'Second Class Upper (4.38 / 5.00 CGPA)', 'Provincial Government Scholarship',
  'UIBE Beijing, Shanghai University of Finance and Economics', 'Beijing, Shanghai',
  10, 'final_payment_pending', 'paid', 200.00, NOW(), 'paid', 250.00, NOW(), 'unpaid', 850.00,
  '01a1d545-92a5-73ed-9f51-b861bd70bee7', '["University of International Business and Economics (UIBE Beijing)", "Shanghai Jiao Tong University"]',
  'Admitted to UIBE Beijing with scholarship!', 'Congratulations! Please complete Stage 10 final processing fee.', NOW(), NOW()
),
(
  UUID(), 'SCH-2026-1005', 'tok_somto_eze_2026', 'Somtochukwu David Eze', 'somto.eze@example.ng',
  '+2348076543210', '+2348076543210', '2005-01-30', 'Male', 'Nigerian',
  'Independence Layout, Enugu, Enugu State', 'A16789012', '2030-05-18', 'undergraduate',
  'Clinical Medicine & Surgery (MBBS - English Medium)', 'English', 'Loyola Jesuit College Abuja', 'Sciences',
  '2023', 'WASSCE: 8 A1 Distinctions', 'Full Scholarship (CSC / Chinese Government)',
  'China Medical University, Nanjing Medical University', 'Shenyang, Nanjing',
  11, 'admission_collected', 'paid', 200.00, NOW(), 'paid', 250.00, NOW(), 'paid', 850.00,
  '01a1d545-92a5-73ed-9f51-b861bd70bee7', '["China Medical University (Shenyang)", "Nanjing Medical University"]',
  'Admission notice and JW202 received from CMU Shenyang.', 'Your official JW202 and Admission Package have arrived!', NOW(), NOW()
);

-- ==============================================================================
-- SECTION 20: Add NIN & Academic Publication Support to Scholarship Applications
-- ==============================================================================
ALTER TABLE `scholarship_applications`
ADD COLUMN `passport_status` VARCHAR(50) NOT NULL DEFAULT 'available' AFTER `residential_address`,
ADD COLUMN `nin_number` VARCHAR(50) NULL AFTER `passport_expiry_date`,
ADD COLUMN `nin_slip_path` VARCHAR(255) NULL AFTER `passport_data_page_path`,
ADD COLUMN `academic_publication_link` VARCHAR(1000) NULL AFTER `gpa_or_grade`;

-- ==============================================================================
-- SECTION 21: Configure Scholarship Admin (Khalifa Yakubu)
-- ==============================================================================
INSERT IGNORE INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) 
VALUES (UUID(), 'scholar_agent', 'web', NOW(), NOW());

INSERT INTO `users` (`id`, `name`, `email`, `password`, `email_verified_at`, `created_at`, `updated_at`)
VALUES (
    UUID(),
    'Khalifa Yakubu',
    'Khalipayakubu@gmail.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- bcrypt('password')
    NOW(),
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE `name` = 'Khalifa Yakubu';

INSERT IGNORE INTO `model_has_roles` (`role_id`, `model_type`, `model_id`)
SELECT r.`id`, 'App\\Models\\User', u.`id`
FROM `roles` r, `users` u
WHERE r.`name` IN ('admin', 'scholar_agent') AND u.`email` = 'Khalipayakubu@gmail.com';

SET FOREIGN_KEY_CHECKS = 1;

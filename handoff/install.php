<?php

defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

if (!$CI->db->table_exists(db_prefix() . 'handoffs')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "handoffs` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `client_id` INT UNSIGNED NOT NULL,
      `project_id` INT UNSIGNED NULL,
      `contract_id` INT UNSIGNED NULL,
      `title` VARCHAR(191) NOT NULL,
      `description` MEDIUMTEXT NULL,
      `file_name` VARCHAR(255) NULL,
      `file_path` VARCHAR(255) NULL,
      `file_size` BIGINT UNSIGNED NULL,
      `mime_type` VARCHAR(120) NULL,
      `render_file_path` VARCHAR(255) NULL,
      `extracted_dir` VARCHAR(255) NULL,
      `delivered_by_name` VARCHAR(191) NULL,
      `delivered_signature_path` VARCHAR(255) NULL,
      `accepted_display_name` VARCHAR(191) NULL,
      `accepted_date` DATETIME NULL,
      `token_hash` VARCHAR(128) NULL,
      `expires_at` DATETIME NULL,
      `sent_to_contact_id` INT UNSIGNED NULL,
      `sent_to_email` VARCHAR(191) NULL,
      `sent_at` DATETIME NULL,
      `sent_by` INT UNSIGNED NULL,
      `status` VARCHAR(20) NOT NULL DEFAULT 'draft',
      `signed_at` DATETIME NULL,
      `created_at` DATETIME NOT NULL,
      `updated_at` DATETIME NULL,
      PRIMARY KEY (`id`),
      KEY `client_id` (`client_id`),
      KEY `project_id` (`project_id`),
      KEY `contract_id` (`contract_id`),
      KEY `status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

$handoffTable = db_prefix() . 'handoffs';
if ($CI->db->table_exists($handoffTable)) {
    if (!$CI->db->field_exists('render_file_path', $handoffTable)) {
        $CI->db->query('ALTER TABLE `' . $handoffTable . '` ADD COLUMN `render_file_path` VARCHAR(255) NULL AFTER `mime_type`');
    }
    if (!$CI->db->field_exists('extracted_dir', $handoffTable)) {
        $CI->db->query('ALTER TABLE `' . $handoffTable . '` ADD COLUMN `extracted_dir` VARCHAR(255) NULL AFTER `render_file_path`');
    }
    if (!$CI->db->field_exists('delivered_by_name', $handoffTable)) {
        $CI->db->query('ALTER TABLE `' . $handoffTable . '` ADD COLUMN `delivered_by_name` VARCHAR(191) NULL AFTER `extracted_dir`');
    }
    if (!$CI->db->field_exists('delivered_signature_path', $handoffTable)) {
        $CI->db->query('ALTER TABLE `' . $handoffTable . '` ADD COLUMN `delivered_signature_path` VARCHAR(255) NULL AFTER `delivered_by_name`');
    }
    if (!$CI->db->field_exists('accepted_display_name', $handoffTable)) {
        $CI->db->query('ALTER TABLE `' . $handoffTable . '` ADD COLUMN `accepted_display_name` VARCHAR(191) NULL AFTER `delivered_signature_path`');
    }
    if (!$CI->db->field_exists('accepted_date', $handoffTable)) {
        $CI->db->query('ALTER TABLE `' . $handoffTable . '` ADD COLUMN `accepted_date` DATETIME NULL AFTER `accepted_display_name`');
    }
}

if (!$CI->db->table_exists(db_prefix() . 'handoff_signoffs')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "handoff_signoffs` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `handoff_id` INT UNSIGNED NOT NULL,
      `signer_name` VARCHAR(191) NOT NULL,
      `signer_email` VARCHAR(191) NOT NULL,
      `signature_path` VARCHAR(255) NULL,
      `notes` MEDIUMTEXT NULL,
      `ip_address` VARCHAR(64) NULL,
      `user_agent` VARCHAR(255) NULL,
      `signed_at` DATETIME NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `handoff_unique` (`handoff_id`),
      KEY `signed_at` (`signed_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!total_rows(db_prefix() . 'emailtemplates', ['slug' => 'handoff-signoff-request'])) {
    create_email_template(
        'Project Handoff Sign-Off Request',
        '<p>Hello {contact_firstname} {contact_lastname},</p><p>Please review and sign off this handoff: <strong>{handoff_title}</strong>.</p><p><a href="{handoff_sign_url}">{handoff_sign_url}</a></p><p>This link expires on {handoff_expires_at}.</p><p>{companyname}</p>',
        'handoff',
        'Handoff Sign-Off Request',
        'handoff-signoff-request',
        1
    );
}

if (!total_rows(db_prefix() . 'emailtemplates', ['slug' => 'handoff-signed-sender-notice'])) {
    create_email_template(
        'Handoff Signed - Sender Notice',
        '<p>The handoff <strong>{handoff_title}</strong> has been signed by {handoff_signer_email} on {handoff_signed_at}.</p><p>{handoff_reference}</p><p><a href="{handoff_admin_url}">{handoff_admin_url}</a></p><p>{companyname}</p>',
        'handoff',
        'Handoff Signed - Sender Notice',
        'handoff-signed-sender-notice',
        1
    );
}

if (!total_rows(db_prefix() . 'emailtemplates', ['slug' => 'handoff-signed-client-receipt'])) {
    create_email_template(
        'Handoff Signed - Client Receipt',
        '<p>Your handoff <strong>{handoff_title}</strong> was signed successfully on {handoff_signed_at}.</p><p>{handoff_reference}</p><p>{companyname}</p>',
        'handoff',
        'Handoff Signed - Client Receipt',
        'handoff-signed-client-receipt',
        1
    );
}

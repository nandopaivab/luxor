-- ==============================================================================
-- LUXOR NEGÓCIOS IMOBILIÁRIOS — SCHEMA COMPLETO MYSQL 8 / MARIADB
-- Charset: utf8mb4 | Engine: InnoDB
-- ==============================================================================

SET NAMES utf8mb4;
SET TIME_ZONE = '-03:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------------------------
-- 1. ROLES (Perfis de Acesso)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(50) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. PERMISSIONS (Permissões Granulares)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `permissions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(80) NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_permissions_slug` (`slug`),
    KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 3. ROLE_PERMISSIONS (Relação N:N Perfis x Permissões)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `role_permissions` (
    `role_id` INT UNSIGNED NOT NULL,
    `permission_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 4. USERS (Usuários do Painel Administrativo)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(180) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30) DEFAULT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_users_email` (`email`),
    KEY `idx_users_role` (`role_id`),
    KEY `idx_users_active` (`is_active`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 5. BROKERS (Corretores de Imóveis)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `brokers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `creci` VARCHAR(40) NOT NULL,
    `whatsapp` VARCHAR(30) DEFAULT NULL,
    `specialty` VARCHAR(150) DEFAULT NULL,
    `bio` TEXT DEFAULT NULL,
    `photo` VARCHAR(255) DEFAULT NULL,
    `commission_rate` DECIMAL(5,2) DEFAULT NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_brokers_user` (`user_id`),
    KEY `idx_brokers_active` (`is_active`),
    CONSTRAINT `fk_brokers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 6. CITIES (Cidades Atendidas)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cities` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL,
    `state` VARCHAR(80) NOT NULL DEFAULT 'Espírito Santo',
    `uf` CHAR(2) NOT NULL DEFAULT 'ES',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_cities_slug_uf` (`slug`, `uf`),
    KEY `idx_cities_uf` (`uf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 7. NEIGHBORHOODS (Bairros)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `neighborhoods` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `city_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_neighborhood_city_slug` (`city_id`, `slug`),
    KEY `idx_neighborhoods_city` (`city_id`),
    CONSTRAINT `fk_neighborhoods_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 8. PROPERTY_TYPES (Tipos de Imóvel)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `property_types` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL,
    `schema_type` VARCHAR(60) NOT NULL DEFAULT 'Residence',
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_property_types_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 9. PROPERTY_FEATURES (Características e Diferenciais)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `property_features` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL,
    `icon` VARCHAR(60) DEFAULT 'bi-check2-circle',
    `category` VARCHAR(60) DEFAULT 'diferenciais',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_property_features_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 10. PROPERTIES (Imóveis)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `properties` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `internal_code` VARCHAR(30) NOT NULL,
    `title` VARCHAR(220) NOT NULL,
    `slug` VARCHAR(240) NOT NULL,
    `subtitle` VARCHAR(220) DEFAULT NULL,
    `description` LONGTEXT NOT NULL,
    `highlights` TEXT DEFAULT NULL,
    `property_type_id` INT UNSIGNED NOT NULL,
    `purpose` ENUM('venda', 'locacao', 'venda_locacao') NOT NULL DEFAULT 'venda',
    `price` DECIMAL(15,2) DEFAULT NULL,
    `rent_price` DECIMAL(12,2) DEFAULT NULL,
    `previous_price` DECIMAL(15,2) DEFAULT NULL,
    `price_on_request` TINYINT(1) NOT NULL DEFAULT 0,
    `condo_fee` DECIMAL(10,2) DEFAULT NULL,
    `iptu_annual` DECIMAL(10,2) DEFAULT NULL,
    `built_area` DECIMAL(10,2) DEFAULT NULL,
    `land_area` DECIMAL(12,2) DEFAULT NULL,
    `bedrooms` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `suites` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `bathrooms` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `parking_spaces` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `address` VARCHAR(220) DEFAULT NULL,
    `address_number` VARCHAR(30) DEFAULT NULL,
    `address_complement` VARCHAR(120) DEFAULT NULL,
    `neighborhood_id` INT UNSIGNED DEFAULT NULL,
    `city_id` INT UNSIGNED NOT NULL,
    `state` VARCHAR(80) NOT NULL DEFAULT 'Espírito Santo',
    `uf` CHAR(2) NOT NULL DEFAULT 'ES',
    `zipcode` VARCHAR(15) DEFAULT NULL,
    `latitude` DECIMAL(10,7) DEFAULT NULL,
    `longitude` DECIMAL(10,7) DEFAULT NULL,
    `video_url` VARCHAR(500) DEFAULT NULL,
    `virtual_tour_url` VARCHAR(500) DEFAULT NULL,
    `badge_label` VARCHAR(50) DEFAULT NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_published` TINYINT(1) NOT NULL DEFAULT 0,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('disponivel', 'reservado', 'vendido', 'alugado') NOT NULL DEFAULT 'disponivel',
    `broker_id` INT UNSIGNED DEFAULT NULL,
    `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_properties_code` (`internal_code`),
    UNIQUE KEY `uk_properties_slug` (`slug`),
    KEY `idx_properties_search` (`is_published`, `status`, `purpose`, `city_id`, `neighborhood_id`),
    KEY `idx_properties_price` (`price`),
    KEY `idx_properties_rent_price` (`rent_price`),
    KEY `idx_properties_type` (`property_type_id`),
    KEY `idx_properties_bedrooms` (`bedrooms`),
    KEY `idx_properties_featured` (`is_featured`, `is_published`),
    KEY `idx_properties_broker` (`broker_id`),
    KEY `idx_properties_published_at` (`published_at`),
    KEY `idx_properties_deleted_at` (`deleted_at`),
    CONSTRAINT `fk_properties_type` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`),
    CONSTRAINT `fk_properties_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
    CONSTRAINT `fk_properties_neighborhood` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_properties_broker` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_properties_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 11. PROPERTY_IMAGES (Galeria de Fotos dos Imóveis)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `property_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `property_id` INT UNSIGNED NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `webp_path` VARCHAR(255) DEFAULT NULL,
    `alt_text` VARCHAR(255) DEFAULT NULL,
    `caption` VARCHAR(255) DEFAULT NULL,
    `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_property_images_prop` (`property_id`, `is_primary`, `sort_order`),
    CONSTRAINT `fk_property_images_prop` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 12. PROPERTY_FEATURE_REL (Relação N:N Imóveis x Características)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `property_feature_rel` (
    `property_id` INT UNSIGNED NOT NULL,
    `feature_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`property_id`, `feature_id`),
    KEY `idx_pfr_feature` (`feature_id`),
    CONSTRAINT `fk_pfr_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pfr_feature` FOREIGN KEY (`feature_id`) REFERENCES `property_features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 13. LEAD_STATUS (Etapas Comerciais do CRM / Kanban)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lead_status` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(60) NOT NULL,
    `name` VARCHAR(80) NOT NULL,
    `color` VARCHAR(20) NOT NULL DEFAULT '#C8A45D',
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_final` TINYINT(1) NOT NULL DEFAULT 0,
    `is_converted` TINYINT(1) NOT NULL DEFAULT 0,
    `is_lost` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_lead_status_slug` (`slug`),
    KEY `idx_lead_status_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 14. LEADS (CRM — Cadastro Central de Leads e Proprietários)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leads` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(160) NOT NULL,
    `phone` VARCHAR(30) DEFAULT NULL,
    `whatsapp` VARCHAR(30) DEFAULT NULL,
    `email` VARCHAR(180) DEFAULT NULL,
    `interest_type` VARCHAR(80) NOT NULL DEFAULT 'compra',
    `property_id` INT UNSIGNED DEFAULT NULL,
    `city_interest` VARCHAR(120) DEFAULT NULL,
    `neighborhood_interest` VARCHAR(120) DEFAULT NULL,
    `estimated_value` DECIMAL(15,2) DEFAULT NULL,
    `property_type_interest` VARCHAR(80) DEFAULT NULL,
    `bedrooms_interest` TINYINT UNSIGNED DEFAULT NULL,
    `area_interest` DECIMAL(10,2) DEFAULT NULL,
    `source` VARCHAR(80) NOT NULL DEFAULT 'site_contato',
    `campaign` VARCHAR(150) DEFAULT NULL,
    `utm_source` VARCHAR(120) DEFAULT NULL,
    `utm_medium` VARCHAR(120) DEFAULT NULL,
    `utm_campaign` VARCHAR(150) DEFAULT NULL,
    `utm_content` VARCHAR(150) DEFAULT NULL,
    `utm_term` VARCHAR(150) DEFAULT NULL,
    `referrer_url` VARCHAR(500) DEFAULT NULL,
    `landing_page` VARCHAR(500) DEFAULT NULL,
    `status_id` INT UNSIGNED NOT NULL,
    `broker_id` INT UNSIGNED DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `lgpd_consent` TINYINT(1) NOT NULL DEFAULT 0,
    `lgpd_consent_at` DATETIME DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0,
    `last_interaction_at` DATETIME DEFAULT NULL,
    `converted_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_leads_status` (`status_id`),
    KEY `idx_leads_broker` (`broker_id`),
    KEY `idx_leads_property` (`property_id`),
    KEY `idx_leads_source` (`source`),
    KEY `idx_leads_phone` (`phone`),
    KEY `idx_leads_whatsapp` (`whatsapp`),
    KEY `idx_leads_email` (`email`),
    KEY `idx_leads_created_at` (`created_at`),
    KEY `idx_leads_last_interaction` (`last_interaction_at`),
    CONSTRAINT `fk_leads_status` FOREIGN KEY (`status_id`) REFERENCES `lead_status` (`id`),
    CONSTRAINT `fk_leads_broker` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_leads_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 15. LEAD_INTERACTIONS (Histórico Completo de Interações)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lead_interactions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `interaction_type` VARCHAR(40) NOT NULL DEFAULT 'nota',
    `title` VARCHAR(180) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `old_status_id` INT UNSIGNED DEFAULT NULL,
    `new_status_id` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_li_lead` (`lead_id`, `created_at`),
    KEY `idx_li_user` (`user_id`),
    CONSTRAINT `fk_li_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_li_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 16. LEAD_TASKS (Tarefas e Agendamentos de Retorno)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lead_tasks` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` INT UNSIGNED NOT NULL,
    `assigned_user_id` INT UNSIGNED DEFAULT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(180) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `due_at` DATETIME NOT NULL,
    `priority` ENUM('baixa', 'media', 'alta') NOT NULL DEFAULT 'media',
    `status` ENUM('pendente', 'concluida', 'cancelada') NOT NULL DEFAULT 'pendente',
    `completed_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_lt_lead` (`lead_id`),
    KEY `idx_lt_assigned_due` (`assigned_user_id`, `status`, `due_at`),
    CONSTRAINT `fk_lt_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_lt_assigned` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_lt_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 17. LEAD_ATTACHMENTS (Fotografias/Documentos Enviados por Proprietários)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lead_attachments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` INT UNSIGNED NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `original_name` VARCHAR(255) NOT NULL,
    `mime_type` VARCHAR(80) NOT NULL,
    `file_size` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_la_lead` (`lead_id`),
    CONSTRAINT `fk_la_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 18. PROPERTY_VISITS (Visitas Agendadas)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `property_visits` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` INT UNSIGNED NOT NULL,
    `property_id` INT UNSIGNED DEFAULT NULL,
    `broker_id` INT UNSIGNED DEFAULT NULL,
    `scheduled_at` DATETIME NOT NULL,
    `status` ENUM('agendada', 'realizada', 'cancelada', 'reagendada') NOT NULL DEFAULT 'agendada',
    `notes` TEXT DEFAULT NULL,
    `feedback` TEXT DEFAULT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pv_lead` (`lead_id`),
    KEY `idx_pv_property` (`property_id`),
    KEY `idx_pv_broker_date` (`broker_id`, `scheduled_at`),
    CONSTRAINT `fk_pv_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pv_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pv_broker` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pv_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 19. PROPERTY_PROPOSALS (Propostas Comerciais)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `property_proposals` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` INT UNSIGNED NOT NULL,
    `property_id` INT UNSIGNED DEFAULT NULL,
    `broker_id` INT UNSIGNED DEFAULT NULL,
    `proposed_value` DECIMAL(15,2) NOT NULL,
    `payment_conditions` TEXT DEFAULT NULL,
    `status` ENUM('enviada', 'em_analise', 'contraproposta', 'aceita', 'recusada') NOT NULL DEFAULT 'enviada',
    `notes` TEXT DEFAULT NULL,
    `proposed_at` DATE NOT NULL,
    `created_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pp_lead` (`lead_id`),
    KEY `idx_pp_property` (`property_id`),
    KEY `idx_pp_status` (`status`),
    CONSTRAINT `fk_pp_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pp_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pp_broker` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pp_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 20. WEBSITE_PAGES (Páginas Institucionais, Legais e SEO Local)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `website_pages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(180) NOT NULL,
    `title` VARCHAR(220) NOT NULL,
    `subtitle` VARCHAR(255) DEFAULT NULL,
    `page_type` ENUM('institutional', 'legal', 'local_seo', 'landing') NOT NULL DEFAULT 'institutional',
    `hero_image` VARCHAR(255) DEFAULT NULL,
    `content_html` LONGTEXT DEFAULT NULL,
    `city_filter` VARCHAR(120) DEFAULT NULL,
    `neighborhood_filter` VARCHAR(120) DEFAULT NULL,
    `purpose_filter` VARCHAR(30) DEFAULT NULL,
    `type_filter` VARCHAR(80) DEFAULT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `is_system` TINYINT(1) NOT NULL DEFAULT 0,
    `updated_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_website_pages_slug` (`slug`),
    KEY `idx_website_pages_type` (`page_type`, `is_published`),
    CONSTRAINT `fk_wp_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 21. WEBSITE_SETTINGS (Configurações Gerais, WhatsApp, Tracking e Módulos)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `website_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
    `label` VARCHAR(150) NOT NULL,
    `field_type` VARCHAR(30) NOT NULL DEFAULT 'text',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_settings_key` (`setting_key`),
    KEY `idx_settings_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 22. SEO_METADATA (Metadados de SEO por Página ou Imóvel)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `seo_metadata` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `entity_type` ENUM('page', 'property', 'global') NOT NULL,
    `entity_id` INT UNSIGNED NOT NULL DEFAULT 0,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` VARCHAR(320) DEFAULT NULL,
    `canonical_url` VARCHAR(500) DEFAULT NULL,
    `og_title` VARCHAR(255) DEFAULT NULL,
    `og_description` VARCHAR(320) DEFAULT NULL,
    `og_image` VARCHAR(255) DEFAULT NULL,
    `robots` VARCHAR(60) NOT NULL DEFAULT 'index, follow',
    `schema_type` VARCHAR(60) DEFAULT NULL,
    `schema_json` TEXT DEFAULT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_seo_entity` (`entity_type`, `entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 23. SEO_REDIRECTS (Redirecionamentos 301/302)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `seo_redirects` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `source_path` VARCHAR(255) NOT NULL,
    `target_path` VARCHAR(500) NOT NULL,
    `status_code` SMALLINT UNSIGNED NOT NULL DEFAULT 301,
    `hits` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_redirects_source` (`source_path`),
    KEY `idx_redirects_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 24. CONTACT_MESSAGES (Registro Bruto de Mensagens e Formulários Públicos)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` INT UNSIGNED DEFAULT NULL,
    `form_type` VARCHAR(50) NOT NULL,
    `name` VARCHAR(160) NOT NULL,
    `email` VARCHAR(180) DEFAULT NULL,
    `phone` VARCHAR(30) DEFAULT NULL,
    `subject` VARCHAR(220) DEFAULT NULL,
    `message` TEXT DEFAULT NULL,
    `payload_json` JSON DEFAULT NULL,
    `lgpd_consent` TINYINT(1) NOT NULL DEFAULT 0,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cm_lead` (`lead_id`),
    KEY `idx_cm_read_created` (`is_read`, `created_at`),
    CONSTRAINT `fk_cm_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 25. ACTIVITY_LOGS (Auditoria Administrativa)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `action` VARCHAR(80) NOT NULL,
    `entity_type` VARCHAR(60) DEFAULT NULL,
    `entity_id` INT UNSIGNED DEFAULT NULL,
    `description` VARCHAR(500) NOT NULL,
    `metadata_json` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_al_user` (`user_id`),
    KEY `idx_al_entity` (`entity_type`, `entity_id`),
    KEY `idx_al_created_at` (`created_at`),
    CONSTRAINT `fk_al_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 26. LOGIN_ATTEMPTS (Controle de Tentativas de Login / Brute Force)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(180) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `success` TINYINT(1) NOT NULL DEFAULT 0,
    `attempted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_la_ip_time` (`ip_address`, `attempted_at`),
    KEY `idx_la_email_time` (`email`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

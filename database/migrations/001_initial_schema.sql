-- =============================================================================
-- Argal Renewable Energy & Infrastructure Development Pvt. Ltd.
-- Migration 001: Initial CMS & Corporate Website Schema
-- Engine: MariaDB 10.4+ / MySQL 8.0+ (InnoDB, utf8mb4_unicode_ci)
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 0. Migration tracking
CREATE TABLE IF NOT EXISTS schema_migrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  migration VARCHAR(191) NOT NULL UNIQUE,
  applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1. Roles, Permissions & Users
CREATE TABLE IF NOT EXISTS roles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(64) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NULL,
  permissions_json LONGTEXT NOT NULL,
  is_system TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_id INT UNSIGNED NOT NULL,
  email VARCHAR(191) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','invited','suspended','archived') NOT NULL DEFAULT 'active',
  last_login_at DATETIME NULL,
  last_login_ip VARCHAR(45) NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role (role_id),
  INDEX idx_users_status (status),
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  succeeded TINYINT(1) NOT NULL DEFAULT 0,
  INDEX idx_login_attempts_lookup (email, ip_address, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Media Library / Assets (created early so content tables can reference it)
CREATE TABLE IF NOT EXISTS media_assets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL UNIQUE,
  filename VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  storage_path VARCHAR(500) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  file_size_bytes BIGINT UNSIGNED NOT NULL DEFAULT 0,
  width_px INT UNSIGNED NULL,
  height_px INT UNSIGNED NULL,
  alt_text VARCHAR(255) NULL,
  caption VARCHAR(500) NULL,
  visibility ENUM('public','private') NOT NULL DEFAULT 'public',
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'published',
  verification_status ENUM('unverified','verified','placeholder','demo') NOT NULL DEFAULT 'placeholder',
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  publish_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_media_visibility (visibility),
  INDEX idx_media_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Public Pages & Page Sections / Blocks
CREATE TABLE IF NOT EXISTS pages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  parent_id INT UNSIGNED NULL,
  slug VARCHAR(255) NOT NULL,
  route_path VARCHAR(255) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  page_type ENUM('core','about','vertical','service','model','technology','portfolio','government','investor','global','partner','career','news','resource','contact','legal') NOT NULL DEFAULT 'core',
  template VARCHAR(100) NOT NULL DEFAULT 'standard',
  title VARCHAR(255) NOT NULL,
  subtitle VARCHAR(500) NULL,
  summary TEXT NULL,
  hero_media_id INT UNSIGNED NULL,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  verification_status ENUM('placeholder','demo','draft_copy','verified') NOT NULL DEFAULT 'placeholder',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  canonical_url VARCHAR(500) NULL,
  schema_type VARCHAR(100) NULL,
  og_media_id INT UNSIGNED NULL,
  noindex TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pages_route_locale (route_path, locale),
  UNIQUE KEY uq_pages_slug_locale (slug, locale),
  INDEX idx_pages_status (status),
  INDEX idx_pages_type (page_type),
  INDEX idx_pages_parent (parent_id),
  CONSTRAINT fk_pages_parent FOREIGN KEY (parent_id) REFERENCES pages(id) ON DELETE SET NULL,
  CONSTRAINT fk_pages_hero_media FOREIGN KEY (hero_media_id) REFERENCES media_assets(id) ON DELETE SET NULL,
  CONSTRAINT fk_pages_og_media FOREIGN KEY (og_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS page_sections (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_id INT UNSIGNED NOT NULL,
  section_key VARCHAR(100) NOT NULL,
  block_type VARCHAR(80) NOT NULL,
  heading VARCHAR(255) NULL,
  content_json LONGTEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_page_section (page_id, section_key),
  INDEX idx_sections_page_order (page_id, sort_order),
  CONSTRAINT fk_sections_page FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Navigation Menus & Menu Items
CREATE TABLE IF NOT EXISTS navigation_menus (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  location ENUM('header_primary','header_utility','mega_menu','footer_col','mobile_drawer','sidebar') NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'published',
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS navigation_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  menu_id INT UNSIGNED NOT NULL,
  parent_id INT UNSIGNED NULL,
  page_id INT UNSIGNED NULL,
  label VARCHAR(150) NOT NULL,
  subtitle VARCHAR(255) NULL,
  url VARCHAR(500) NOT NULL,
  target VARCHAR(20) NOT NULL DEFAULT '_self',
  column_group VARCHAR(80) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_nav_items_menu (menu_id, sort_order),
  CONSTRAINT fk_nav_items_menu FOREIGN KEY (menu_id) REFERENCES navigation_menus(id) ON DELETE CASCADE,
  CONSTRAINT fk_nav_items_parent FOREIGN KEY (parent_id) REFERENCES navigation_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_nav_items_page FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Business Verticals & Service Pages
CREATE TABLE IF NOT EXISTS business_verticals (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  parent_id INT UNSIGNED NULL,
  page_id INT UNSIGNED NULL,
  slug VARCHAR(150) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  name VARCHAR(200) NOT NULL,
  category_group ENUM('renewable_energy','power_grid','infrastructure','business_model') NOT NULL,
  summary TEXT NULL,
  hero_media_id INT UNSIGNED NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_vertical_slug_locale (slug, locale),
  INDEX idx_vertical_group (category_group),
  CONSTRAINT fk_vertical_parent FOREIGN KEY (parent_id) REFERENCES business_verticals(id) ON DELETE SET NULL,
  CONSTRAINT fk_vertical_page FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE SET NULL,
  CONSTRAINT fk_vertical_media FOREIGN KEY (hero_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Technology Divisions
CREATE TABLE IF NOT EXISTS technology_divisions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_id INT UNSIGNED NULL,
  slug VARCHAR(150) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  name VARCHAR(180) NOT NULL,
  summary TEXT NULL,
  concept_status ENUM('concept','framework','pilot','active') NOT NULL DEFAULT 'concept',
  capabilities_json LONGTEXT NULL,
  hero_media_id INT UNSIGNED NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tech_slug_locale (slug, locale),
  CONSTRAINT fk_tech_page FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE SET NULL,
  CONSTRAINT fk_tech_media FOREIGN KEY (hero_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Project Categories & Locations
CREATE TABLE IF NOT EXISTS project_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'published',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS project_locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  country_code VARCHAR(3) NOT NULL DEFAULT 'IND',
  country_name VARCHAR(100) NOT NULL,
  state_region VARCHAR(120) NULL,
  city_site VARCHAR(150) NULL,
  is_target_market TINYINT(1) NOT NULL DEFAULT 0,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Projects & Project Milestones
CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  category_id INT UNSIGNED NULL,
  location_id INT UNSIGNED NULL,
  name VARCHAR(255) NOT NULL,
  -- Strict separation of Proposed vs Awarded/Ongoing/Completed
  project_status ENUM('proposed','upcoming','ongoing','completed','on_hold','cancelled') NOT NULL DEFAULT 'proposed',
  -- Optional award status populated ONLY when confirmed evidence exists
  award_status ENUM('none','loi_received','awarded','contract_signed') NULL DEFAULT NULL,
  award_evidence_note VARCHAR(500) NULL,
  capacity_label VARCHAR(120) NULL,
  description TEXT NULL,
  scope_summary TEXT NULL,
  technical_summary TEXT NULL,
  cover_media_id INT UNSIGNED NULL,
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_projects_slug_locale (slug, locale),
  INDEX idx_projects_status (project_status),
  INDEX idx_projects_workflow (status),
  INDEX idx_projects_category (category_id),
  CONSTRAINT fk_projects_cat FOREIGN KEY (category_id) REFERENCES project_categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_projects_loc FOREIGN KEY (location_id) REFERENCES project_locations(id) ON DELETE SET NULL,
  CONSTRAINT fk_projects_media FOREIGN KEY (cover_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS project_milestones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id INT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  target_date DATE NULL,
  actual_date DATE NULL,
  milestone_status ENUM('planned','in_progress','completed','delayed','cancelled') NOT NULL DEFAULT 'planned',
  sort_order INT NOT NULL DEFAULT 0,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_milestones_project (project_id, sort_order),
  CONSTRAINT fk_milestones_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Project Galleries / Media
CREATE TABLE IF NOT EXISTS project_media (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id INT UNSIGNED NOT NULL,
  media_id INT UNSIGNED NOT NULL,
  caption VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_project_media (project_id, media_id),
  CONSTRAINT fk_proj_media_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  CONSTRAINT fk_proj_media_asset FOREIGN KEY (media_id) REFERENCES media_assets(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Government / Tender / EOI / RFQ / RFP Records
CREATE TABLE IF NOT EXISTS tenders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL UNIQUE,
  reference_no VARCHAR(100) NULL,
  tender_type ENUM('tender','eoi','rfq','rfp','prequalification') NOT NULL DEFAULT 'tender',
  title VARCHAR(255) NOT NULL,
  issuing_authority VARCHAR(200) NULL,
  sector VARCHAR(120) NULL,
  summary TEXT NULL,
  submission_deadline DATETIME NULL,
  document_media_id INT UNSIGNED NULL,
  tender_status ENUM('upcoming','open','under_evaluation','closed','cancelled') NOT NULL DEFAULT 'upcoming',
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_tenders_type (tender_type),
  INDEX idx_tenders_status (tender_status),
  CONSTRAINT fk_tenders_doc FOREIGN KEY (document_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Investor Enquiry Categories & Submissions
CREATE TABLE IF NOT EXISTS investor_enquiry_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  description VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS investor_enquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_code VARCHAR(32) NOT NULL UNIQUE,
  category_id INT UNSIGNED NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(191) NOT NULL,
  phone VARCHAR(50) NULL,
  organization VARCHAR(200) NULL,
  ticket_size_range VARCHAR(100) NULL,
  message TEXT NOT NULL,
  workflow_status ENUM('new','reviewing','responded','closed','spam') NOT NULL DEFAULT 'new',
  assigned_to INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_inv_enq_status (workflow_status),
  CONSTRAINT fk_inv_enq_cat FOREIGN KEY (category_id) REFERENCES investor_enquiry_categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_inv_enq_user FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Partners, Vendors, Suppliers & Contractors
CREATE TABLE IF NOT EXISTS partners_vendors (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL UNIQUE,
  entity_type ENUM('partner','vendor','supplier','contractor','epc_partner','business_associate') NOT NULL,
  company_name VARCHAR(200) NOT NULL,
  contact_name VARCHAR(150) NOT NULL,
  email VARCHAR(191) NOT NULL,
  phone VARCHAR(50) NULL,
  country VARCHAR(100) NOT NULL DEFAULT 'India',
  capabilities TEXT NULL,
  document_media_id INT UNSIGNED NULL,
  registration_status ENUM('submitted','under_review','approved','rejected','suspended','archived') NOT NULL DEFAULT 'submitted',
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pv_type (entity_type),
  INDEX idx_pv_status (registration_status),
  CONSTRAINT fk_pv_doc FOREIGN KEY (document_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Careers & Job Openings
CREATE TABLE IF NOT EXISTS job_openings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  title VARCHAR(200) NOT NULL,
  department VARCHAR(120) NOT NULL,
  location_label VARCHAR(150) NOT NULL,
  employment_type ENUM('full_time','part_time','contract','internship','consultant') NOT NULL DEFAULT 'full_time',
  experience_range VARCHAR(80) NULL,
  summary TEXT NULL,
  responsibilities TEXT NULL,
  qualifications TEXT NULL,
  application_deadline DATE NULL,
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_jobs_slug_locale (slug, locale),
  INDEX idx_jobs_status (status),
  INDEX idx_jobs_dept (department)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Job Applications & Resume Files
CREATE TABLE IF NOT EXISTS job_applications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_code VARCHAR(32) NOT NULL UNIQUE,
  job_id INT UNSIGNED NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(191) NOT NULL,
  phone VARCHAR(50) NULL,
  current_organization VARCHAR(200) NULL,
  target_role VARCHAR(200) NULL,
  cover_note TEXT NULL,
  resume_media_id INT UNSIGNED NULL,
  application_status ENUM('received','shortlisted','interviewing','offered','rejected','archived') NOT NULL DEFAULT 'received',
  reviewed_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_apps_job (job_id),
  INDEX idx_apps_status (application_status),
  CONSTRAINT fk_apps_job FOREIGN KEY (job_id) REFERENCES job_openings(id) ON DELETE SET NULL,
  CONSTRAINT fk_apps_resume FOREIGN KEY (resume_media_id) REFERENCES media_assets(id) ON DELETE SET NULL,
  CONSTRAINT fk_apps_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. General Enquiries (supports all 8 enquiry form types)
CREATE TABLE IF NOT EXISTS enquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_code VARCHAR(32) NOT NULL UNIQUE,
  form_type ENUM(
    'corporate_enquiry',
    'project_enquiry',
    'investor_enquiry',
    'client_enquiry',
    'epc_partnership',
    'vendor_registration',
    'supplier_registration',
    'career_application'
  ) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(191) NOT NULL,
  phone VARCHAR(50) NULL,
  organization VARCHAR(200) NULL,
  subject VARCHAR(255) NULL,
  message TEXT NOT NULL,
  attachment_media_id INT UNSIGNED NULL,
  source_page VARCHAR(255) NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  workflow_status ENUM('new','in_review','assigned','responded','closed','spam') NOT NULL DEFAULT 'new',
  assigned_to INT UNSIGNED NULL,
  internal_notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_enq_form_type (form_type),
  INDEX idx_enq_status (workflow_status),
  INDEX idx_enq_created (created_at),
  CONSTRAINT fk_enq_attachment FOREIGN KEY (attachment_media_id) REFERENCES media_assets(id) ON DELETE SET NULL,
  CONSTRAINT fk_enq_assignee FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. News, Press Releases & Announcements
CREATE TABLE IF NOT EXISTS news_articles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  article_type ENUM('news','press_release','announcement','event','insight') NOT NULL DEFAULT 'news',
  title VARCHAR(255) NOT NULL,
  excerpt VARCHAR(500) NULL,
  body LONGTEXT NOT NULL,
  cover_media_id INT UNSIGNED NULL,
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_news_slug_locale (slug, locale),
  INDEX idx_news_status (status),
  INDEX idx_news_type (article_type),
  CONSTRAINT fk_news_media FOREIGN KEY (cover_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Corporate Resources / Downloadable Documents
CREATE TABLE IF NOT EXISTS corporate_resources (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(191) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  resource_category ENUM('brochure','company_profile','presentation','credentials','policy','report','other') NOT NULL DEFAULT 'brochure',
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  version_label VARCHAR(40) NULL,
  file_media_id INT UNSIGNED NULL,
  is_demo TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_resources_slug_locale (slug, locale),
  INDEX idx_resources_cat (resource_category),
  CONSTRAINT fk_resources_media FOREIGN KEY (file_media_id) REFERENCES media_assets(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Localized Content / Translations
CREATE TABLE IF NOT EXISTS translations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  locale VARCHAR(10) NOT NULL,
  translation_group VARCHAR(80) NOT NULL DEFAULT 'ui',
  translation_key VARCHAR(191) NOT NULL,
  translation_value TEXT NOT NULL,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'published',
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_translation (locale, translation_group, translation_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. SEO Metadata Overrides & Redirects
CREATE TABLE IF NOT EXISTS seo_redirects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  source_path VARCHAR(255) NOT NULL UNIQUE,
  target_url VARCHAR(500) NOT NULL,
  http_code SMALLINT UNSIGNED NOT NULL DEFAULT 301,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  hit_count INT UNSIGNED NOT NULL DEFAULT 0,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. Legal / Policy Pages
CREATE TABLE IF NOT EXISTS legal_pages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL,
  locale VARCHAR(10) NOT NULL DEFAULT 'en',
  title VARCHAR(200) NOT NULL,
  body LONGTEXT NOT NULL,
  version_label VARCHAR(40) NOT NULL DEFAULT '1.0-draft',
  effective_date DATE NULL,
  status ENUM('draft','in_review','approved','published','archived') NOT NULL DEFAULT 'draft',
  seo_title VARCHAR(255) NULL,
  seo_description VARCHAR(500) NULL,
  publish_at DATETIME NULL,
  created_by INT UNSIGNED NULL,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_legal_slug_locale (slug, locale)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. Site-Wide Settings & Contact Details
CREATE TABLE IF NOT EXISTS site_settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_group VARCHAR(80) NOT NULL DEFAULT 'general',
  setting_key VARCHAR(120) NOT NULL UNIQUE,
  setting_value TEXT NULL,
  value_type ENUM('string','text','json','bool','email','url') NOT NULL DEFAULT 'string',
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. Form Routing & Notification Settings
CREATE TABLE IF NOT EXISTS form_routing_rules (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  form_type VARCHAR(80) NOT NULL UNIQUE,
  recipient_emails VARCHAR(500) NOT NULL,
  cc_emails VARCHAR(500) NULL,
  send_auto_reply TINYINT(1) NOT NULL DEFAULT 1,
  auto_reply_subject VARCHAR(255) NULL,
  webhook_target_key VARCHAR(100) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 23. Admin Audit Log & Content Revision History
CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  user_email VARCHAR(191) NULL,
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(80) NOT NULL,
  entity_id VARCHAR(100) NULL,
  summary VARCHAR(500) NULL,
  diff_json LONGTEXT NULL,
  ip_address VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_entity (entity_type, entity_id),
  INDEX idx_audit_user (user_id),
  INDEX idx_audit_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS content_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entity_type VARCHAR(80) NOT NULL,
  entity_id INT UNSIGNED NOT NULL,
  version_no INT UNSIGNED NOT NULL,
  status_snapshot VARCHAR(40) NOT NULL,
  payload_json LONGTEXT NOT NULL,
  change_note VARCHAR(255) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_revision (entity_type, entity_id, version_no),
  INDEX idx_rev_lookup (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Future-Ready Extension Boundary (Integration Endpoints / Webhooks — disabled by default)
CREATE TABLE IF NOT EXISTS integration_endpoints (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  endpoint_key VARCHAR(100) NOT NULL UNIQUE,
  integration_type ENUM('crm','erp','ai_copilot','analytics','investor_portal','vendor_portal','dms','webhook') NOT NULL,
  label VARCHAR(150) NOT NULL,
  target_url VARCHAR(500) NULL,
  is_enabled TINYINT(1) NOT NULL DEFAULT 0,
  config_meta_json LONGTEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

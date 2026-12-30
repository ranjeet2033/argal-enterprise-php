-- =============================================================================
-- Migration 002: Admin CMS RBAC Roles & Status Extensions
-- =============================================================================

SET NAMES utf8mb4;

-- Ensure enquiry statuses include reviewed, in_progress alongside existing states
ALTER TABLE enquiries
  MODIFY COLUMN workflow_status ENUM('new','reviewed','assigned','in_progress','responded','closed','spam') NOT NULL DEFAULT 'new';

-- Add optional media tags for search/filtering in Media Library
ALTER TABLE media_assets
  ADD COLUMN IF NOT EXISTS tags VARCHAR(255) NULL AFTER caption;

-- Ensure all 7 requested Admin RBAC roles exist cleanly
INSERT INTO roles (slug, name, description, permissions_json, is_system) VALUES
  ('super_admin', 'Super Admin', 'Full control, user/role configuration, site settings, publish and restore.', '["*"]', 1),
  ('administrator', 'Administrator', 'Manage content, media, projects, news, resources and selected settings.', '["dashboard.view","content.read","content.create","content.edit","content.submit_review","content.archive","media.manage","projects.manage","news.manage","resources.manage","tenders.manage","menus.manage","services.manage","tech.manage","translations.manage","seo.manage","settings.selected","audit.read"]', 1),
  ('editor', 'Editor', 'Create/edit pages and content, submit for review, cannot publish unless granted.', '["dashboard.view","content.read","content.create","content.edit","content.submit_review","media.manage","projects.edit","news.edit","resources.edit","translations.manage"]', 1),
  ('publisher', 'Publisher / Approver', 'Review, approve, publish, unpublish and schedule content.', '["dashboard.view","content.read","content.review","content.approve","content.publish","content.unpublish","content.schedule","audit.read"]', 1),
  ('enquiry_manager', 'Enquiry Manager', 'View, assign, update and export enquiry records only.', '["dashboard.view","enquiries.read","enquiries.manage","enquiries.export","investors.read","investors.manage"]', 1),
  ('hr_manager', 'HR Manager', 'Manage job openings and job applications only.', '["dashboard.view","jobs.manage","applications.manage"]', 1),
  ('vendor_partner_manager', 'Vendor / Partner Manager', 'Manage vendor, supplier, contractor and partner submissions only.', '["dashboard.view","partners.manage","vendors.manage"]', 1)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  description = VALUES(description),
  permissions_json = VALUES(permissions_json);

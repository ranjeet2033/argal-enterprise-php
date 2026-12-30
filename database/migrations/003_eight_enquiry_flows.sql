-- =============================================================================
-- Migration 003: Exact 8 Client-Required Enquiry Flows + Routing Rules
-- =============================================================================

SET NAMES utf8mb4;

ALTER TABLE enquiries
  MODIFY COLUMN form_type ENUM(
    'government_psu',
    'project_epc',
    'investor_funding',
    'international_business',
    'vendor_contractor',
    'technology_partner',
    'careers_recruitment',
    'general_corporate',
    'corporate_enquiry',
    'project_enquiry',
    'investor_enquiry',
    'client_enquiry',
    'epc_partnership',
    'vendor_registration',
    'supplier_registration',
    'career_application'
  ) NOT NULL;

ALTER TABLE enquiries
  ADD COLUMN IF NOT EXISTS consent_accepted TINYINT(1) NOT NULL DEFAULT 0 AFTER message,
  ADD COLUMN IF NOT EXISTS ip_address VARCHAR(45) NULL AFTER locale;

INSERT INTO form_routing_rules (form_type, recipient_emails, auto_reply_subject, is_active) VALUES
  ('government_psu', 'argalrenewableenergy@gmail.com', 'Acknowledgement: Government & PSU Enquiry — Argal', 1),
  ('project_epc', 'argalrenewableenergy@gmail.com', 'Acknowledgement: Project & EPC Enquiry — Argal', 1),
  ('investor_funding', 'argalrenewableenergy@gmail.com', 'Acknowledgement: Investor & Funding Enquiry — Argal', 1),
  ('international_business', 'argalrenewableenergy@gmail.com', 'Acknowledgement: International Business Enquiry — Argal', 1),
  ('vendor_contractor', 'argalrenewableenergy@gmail.com', 'Acknowledgement: Vendor & Contractor Registration — Argal', 1),
  ('technology_partner', 'argalrenewableenergy@gmail.com', 'Acknowledgement: Technology Partnership Enquiry — Argal', 1),
  ('careers_recruitment', 'argalrenewableenergy@gmail.com', 'Acknowledgement: Career Application — Argal', 1),
  ('general_corporate', 'argalrenewableenergy@gmail.com', 'Acknowledgement: General Corporate Enquiry — Argal', 1)
ON DUPLICATE KEY UPDATE is_active = VALUES(is_active);

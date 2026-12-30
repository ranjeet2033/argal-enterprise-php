-- =============================================================================
-- Migration 004: Add 'concept' to pages.verification_status ENUM
-- Fixes missing 'Proposed Division · Concept' hero badge on /technology/*
-- =============================================================================

SET NAMES utf8mb4;

ALTER TABLE pages
  MODIFY COLUMN verification_status ENUM('placeholder','demo','draft_copy','concept','verified') NOT NULL DEFAULT 'placeholder';

UPDATE pages
  SET verification_status = 'concept'
  WHERE route_path = '/technology' OR route_path LIKE '/technology/%';

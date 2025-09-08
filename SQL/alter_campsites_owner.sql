-- Add missing columns for owner-managed campsites
-- Owner link
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS owner_id INT AFTER id;

-- Expand status to include 'pending'
-- Note: MySQL before 8.0 does not support IF NOT EXISTS for MODIFY, so run once
ALTER TABLE campsites MODIFY COLUMN status ENUM('pending','active','inactive') DEFAULT 'pending';

-- Permission flag and extra booking info
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS permission_needed TINYINT(1) NOT NULL DEFAULT 0 AFTER image_url;
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS emergency_contact VARCHAR(100) NULL AFTER permission_needed;
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS checklist TEXT NULL AFTER emergency_contact;
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS rules TEXT NULL AFTER checklist;
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS status_after_approval ENUM('active','inactive') NULL AFTER rules;
-- government/private type for filtering
ALTER TABLE campsites ADD COLUMN IF NOT EXISTS type ENUM('Government','Private') DEFAULT 'Government' AFTER status_after_approval;

-- Guides table to store guide info per campsite
CREATE TABLE IF NOT EXISTS campsite_guides (
  id INT AUTO_INCREMENT PRIMARY KEY,
  campsite_id INT NOT NULL,
  guide_name VARCHAR(120) NOT NULL,
  guide_phone VARCHAR(30) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (campsite_id) REFERENCES campsites(id) ON DELETE CASCADE
);

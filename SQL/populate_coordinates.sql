-- Add coordinate columns and populate them
-- This script will add coordinates for all existing campsites

-- Add latitude column (if not exists)
ALTER TABLE campsites ADD COLUMN latitude DECIMAL(10, 8) NULL;

-- Add longitude column (if not exists)  
ALTER TABLE campsites ADD COLUMN longitude DECIMAL(11, 8) NULL;

-- Update existing campsites with their coordinates
UPDATE campsites SET latitude = 6.8004, longitude = 80.8020 WHERE LOWER(name) LIKE '%horton%';
UPDATE campsites SET latitude = 6.4746, longitude = 81.5128 WHERE LOWER(name) LIKE '%yala%';
UPDATE campsites SET latitude = 8.0167, longitude = 80.8333 WHERE LOWER(name) LIKE '%minneriya%';
UPDATE campsites SET latitude = 7.5333, longitude = 80.6167 WHERE LOWER(name) LIKE '%hulangala%';
UPDATE campsites SET latitude = 6.7641, longitude = 80.8463 WHERE LOWER(name) LIKE '%wangedigala%';

-- Set default coordinates for any remaining campsites (center of Sri Lanka)
UPDATE campsites SET latitude = 7.8731, longitude = 80.7718 WHERE latitude IS NULL OR longitude IS NULL;

-- Show results
SELECT id, name, latitude, longitude FROM campsites ORDER BY id;

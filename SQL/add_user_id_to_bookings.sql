-- Add user_id column to bookings table
ALTER TABLE bookings ADD COLUMN user_id INT AFTER id;

-- Add foreign key constraint (optional)
-- ALTER TABLE bookings ADD CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id);

-- Verify the column was added
DESCRIBE bookings; 
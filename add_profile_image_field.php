<?php
require_once 'SQL/db_connect.php';

try {
    $conn = db_connect();
    
    // Check if profile_image column exists
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
    
    if ($result->num_rows === 0) {
        // Add profile_image column
        $sql = "ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) AFTER role";
        if ($conn->query($sql)) {
            echo "✅ profile_image column added successfully!\n";
        } else {
            echo "❌ Error adding profile_image column: " . $conn->error . "\n";
        }
    } else {
        echo "✅ profile_image column already exists!\n";
    }
    
    // Check if IMG/profile directory exists
    $profile_dir = 'IMG/profile/';
    if (!is_dir($profile_dir)) {
        if (mkdir($profile_dir, 0755, true)) {
            echo "✅ Created IMG/profile/ directory!\n";
        } else {
            echo "❌ Failed to create IMG/profile/ directory!\n";
        }
    } else {
        echo "✅ IMG/profile/ directory already exists!\n";
    }
    
    // Check directory permissions
    if (is_writable($profile_dir)) {
        echo "✅ IMG/profile/ directory is writable!\n";
    } else {
        echo "❌ IMG/profile/ directory is not writable!\n";
        echo "Please set proper permissions (755) on the IMG/profile/ directory.\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 
<?php
// Enable error display for this file only
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Debug Information</h1>";
echo "<p>This file helps diagnose database connection issues.</p>";

// PHP Version
echo "<h2>PHP Information</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>PDO Available: " . (extension_loaded('pdo') ? 'Yes' : 'No') . "</p>";
echo "<p>PDO MySQL Available: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "</p>";

// Check if the required files exist
echo "<h2>File Check</h2>";
$files = [
    '/includes/Database.php',
    '/includes/MetaTag.php',
    '/includes/header.php'
];

foreach ($files as $file) {
    $fullPath = __DIR__ . $file;
    echo "<p>" . $file . ": " . (file_exists($fullPath) ? 'Exists' : 'Missing') . "</p>";
}

// Test database connection
echo "<h2>Database Connection Test</h2>";
try {
    require_once __DIR__ . '/includes/Database.php';
    
    $database = new Database();
    $conn = $database->connect();
    
    if ($conn) {
        echo "<p style='color: green;'>Database connection successful!</p>";
        
        // Check if the meta_tags table exists
        $stmt = $conn->prepare("SHOW TABLES LIKE 'meta_tags'");
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>meta_tags table exists.</p>";
            
            // Check if there are any records
            $stmt = $conn->prepare("SELECT COUNT(*) FROM meta_tags");
            $stmt->execute();
            $count = $stmt->fetchColumn();
            
            echo "<p>Number of records in meta_tags table: " . $count . "</p>";
        } else {
            echo "<p style='color: red;'>meta_tags table does not exist.</p>";
            echo "<h3>Creating meta_tags table...</h3>";
            
            // SQL to create table
            $sql = "CREATE TABLE IF NOT EXISTS `meta_tags` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `page_path` varchar(255) NOT NULL,
                `page_name` varchar(100) NOT NULL,
                `title` varchar(70) NOT NULL,
                `description` varchar(160) DEFAULT NULL,
                `keywords` varchar(255) DEFAULT NULL,
                `og_title` varchar(70) DEFAULT NULL,
                `og_description` varchar(200) DEFAULT NULL,
                `og_image` varchar(255) DEFAULT NULL,
                `canonical_url` varchar(255) DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `page_path` (`page_path`)
            )";
            
            try {
                $conn->exec($sql);
                echo "<p style='color: green;'>meta_tags table created successfully.</p>";
                
                // Insert default record for homepage
                $sql = "INSERT INTO `meta_tags` (`page_path`, `page_name`, `title`, `description`, `keywords`) 
                        VALUES ('/', 'Homepage', 'CompressBytes - Professional File Tools', 
                        'Fast, secure, and easy-to-use web tools for all your file manipulation needs.',
                        'file compression, online tools, compress files')";
                        
                $conn->exec($sql);
                echo "<p style='color: green;'>Default homepage record inserted.</p>";
            } catch(PDOException $e) {
                echo "<p style='color: red;'>Error creating table: " . $e->getMessage() . "</p>";
            }
        }
    } else {
        echo "<p style='color: red;'>Database connection failed. Check your database settings.</p>";
    }
} catch(Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Useful Links</h2>";
echo "<p><a href='/CompressBytes/index.php'>Home Page</a></p>";
echo "<p><a href='/CompressBytes/admin/login.php'>Admin Login</a></p>";

echo "<h2>PHP Error Log</h2>";
echo "<p>Check your PHP error log for more details. Common locations:</p>";
echo "<ul>";
echo "<li>/Applications/XAMPP/xamppfiles/logs/php_error_log</li>";
echo "<li>/Applications/XAMPP/xamppfiles/logs/error_log</li>";
echo "</ul>";
?>

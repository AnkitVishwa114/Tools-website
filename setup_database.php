<?php
// Security configuration
define('SETUP_PASSWORD', 'CompressBytes2024');
define('ALLOWED_IPS', [
    '127.0.0.1',
    '::1',
    'localhost',
    '192.168.1.1',
    $_SERVER['SERVER_ADDR']
]); // Extended IP whitelist

// Check file permissions and fix if needed
$setupFile = __FILE__;
$requiredPermission = 0644; // rw-r--r--

if (file_exists($setupFile) && (fileperms($setupFile) & 0777) !== $requiredPermission) {
    @chmod($setupFile, $requiredPermission);
}

// Verify directory permissions
$setupDir = dirname($setupFile);
$dirPermission = 0755; // rwxr-xr-x

if (file_exists($setupDir) && (fileperms($setupDir) & 0777) !== $dirPermission) {
    @chmod($setupDir, $dirPermission);
}

// Check if setup is locked
if (file_exists(__DIR__ . '/setup.lock')) {
    die('Setup is locked. For security reasons, please remove setup.lock file to run setup again.');
}

// Verify IP address
if (!in_array($_SERVER['REMOTE_ADDR'], ALLOWED_IPS)) {
    header('HTTP/1.1 403 Forbidden');
    die('Access denied. Your IP (' . $_SERVER['REMOTE_ADDR'] . ') is not allowed.');
}

// Check for password protection
session_start();
if (!isset($_SESSION['setup_authorized'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_password'])) {
        if ($_POST['setup_password'] === SETUP_PASSWORD) {
            $_SESSION['setup_authorized'] = true;
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = 'Invalid password. Default password is: CompressBytes2024';
        }
    }
    // Show login form with styling
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>CompressBytes Setup Authentication</title>
        <style>
            body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; line-height: 1.6; margin: 0; padding: 20px; }
            .login-container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
            h2 { color: #2563EB; margin-bottom: 20px; }
            input { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
            button { background: #2563EB; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
            button:hover { background: #1E40AF; }
            .error { color: red; margin-bottom: 10px; }
            .hint { color: #666; font-size: 0.9em; margin-top: 15px; }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h2>Setup Authentication</h2>
            ' . (isset($error) ? '<div class="error">' . $error . '</div>' : '') . '
            <form method="POST">
                <input type="password" name="setup_password" placeholder="Enter setup password" required>
                <button type="submit">Submit</button>
            </form>
            <p class="hint">Default password: CompressBytes2024</p>
        </div>
    </body>
    </html>';
    exit;
}

// If we get here, we're authorized

// Enable error display for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>CompressBytes Website Setup Utility</h1>";
echo "<p>This utility will set up all necessary database structures and initial configurations.</p>";

// Database configuration
$dbConfig = [
    'host' => 'localhost',
    'dbName' => 'compress_bytes',
    'username' => 'root',
    'password' => ''
];

// Define all required tables and their structures
$requiredTables = [
    'meta_tags' => "CREATE TABLE `meta_tags` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `page_path` varchar(255) NOT NULL COMMENT 'URL path like /tools/compress-png',
        `page_name` varchar(100) NOT NULL COMMENT 'Human-readable name',
        `title` varchar(70) NOT NULL COMMENT 'Meta title (max 70 chars)',
        `description` varchar(160) DEFAULT NULL COMMENT 'Meta description (max 160 chars)',
        `keywords` varchar(255) DEFAULT NULL COMMENT 'Meta keywords (comma-separated)',
        `og_title` varchar(70) DEFAULT NULL COMMENT 'OpenGraph title',
        `og_description` varchar(200) DEFAULT NULL COMMENT 'OpenGraph description',
        `og_image` varchar(255) DEFAULT NULL COMMENT 'Path to OpenGraph image',
        `canonical_url` varchar(255) DEFAULT NULL COMMENT 'Canonical URL if different from page_path',
        `author` varchar(100) DEFAULT 'CompressBytes Team' COMMENT 'Content author',
        `language` varchar(10) DEFAULT 'en' COMMENT 'Content language code',
        `theme_color` varchar(10) DEFAULT '#3b82f6' COMMENT 'Browser theme color',
        `robots` varchar(50) DEFAULT 'index, follow' COMMENT 'Robot indexing instructions',
        `revisit_after` varchar(20) DEFAULT '7 days' COMMENT 'Suggested crawler revisit time',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `page_path_unique` (`page_path`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'users' => "CREATE TABLE `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `email` varchar(100) NOT NULL,
        `password` varchar(255) NOT NULL,
        `role` enum('admin','user') DEFAULT 'user',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `last_login` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'compression_history' => "CREATE TABLE `compression_history` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) DEFAULT NULL,
        `file_type` varchar(10) NOT NULL,
        `original_size` int(11) NOT NULL,
        `compressed_size` int(11) NOT NULL,
        `compression_ratio` decimal(5,2) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'settings' => "CREATE TABLE `settings` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `setting_key` varchar(50) NOT NULL,
        `setting_value` text NOT NULL,
        `setting_group` varchar(50) DEFAULT 'general',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `setting_key` (`setting_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

echo "<h2>Pre-installation Checks</h2>";

// Check PHP version
echo "<p>Checking PHP version... ";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "<span style='color: green;'>✅ PHP version " . PHP_VERSION . " OK</span></p>";
} else {
    echo "<span style='color: red;'>❌ Requires PHP 7.4 or higher</span></p>";
    exit;
}

// Check required PHP extensions
$requiredExtensions = ['pdo', 'pdo_mysql', 'gd', 'fileinfo'];
foreach ($requiredExtensions as $ext) {
    echo "<p>Checking {$ext} extension... ";
    if (extension_loaded($ext)) {
        echo "<span style='color: green;'>✅ Loaded</span></p>";
    } else {
        echo "<span style='color: red;'>❌ Not loaded</span></p>";
        exit;
    }
}

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host={$dbConfig['host']}", $dbConfig['username'], $dbConfig['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Connected to MySQL server successfully.</p>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbConfig['dbName']}'");
    
    if ($stmt->rowCount() === 0) {
        echo "<p>Database '{$dbConfig['dbName']}' does not exist. Creating it now...</p>";
        $pdo->exec("CREATE DATABASE `{$dbConfig['dbName']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p style='color: green;'>✅ Database created successfully.</p>";
    } else {
        echo "<p style='color: green;'>✅ Database '{$dbConfig['dbName']}' already exists.</p>";
    }
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host={$dbConfig['host']};dbname={$dbConfig['dbName']}", $dbConfig['username'], $dbConfig['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Installing Database Structure</h2>";
    
    // Check and create each required table
    foreach ($requiredTables as $tableName => $createSQL) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$tableName'");
        
        if ($stmt->rowCount() === 0) {
            echo "<p>Creating table '$tableName'... ";
            $pdo->exec($createSQL);
            echo "<span style='color: green;'>✅ Created</span></p>";
        } else {
            echo "<p>Table '$tableName' exists... ";
            
            // Verify table structure
            $actualColumns = $pdo->query("SHOW COLUMNS FROM `$tableName`")->fetchAll(PDO::FETCH_COLUMN);
            $expectedColumns = array_map(function($col) {
                return preg_replace('/`(\w+)`.*/', '$1', $col);
            }, explode(',', substr($createSQL, strpos($createSQL, '(') + 1)));
            
            $missingColumns = array_diff($expectedColumns, $actualColumns);
            
            if (empty($missingColumns)) {
                echo "<span style='color: green;'>✅ Structure verified</span></p>";
            } else {
                echo "<span style='color: orange;'>⚠️ Missing columns detected</span></p>";
                // Add missing columns logic here
            }
        }
    }

    // Insert default settings if not exists
    $defaultSettings = [
        ['max_file_size', '10485760', 'upload'],
        ['allowed_extensions', 'jpg,jpeg,png,gif,webp', 'upload'],
        ['site_name', 'CompressBytes', 'general'],
        ['contact_email', 'admin@compressbytes.com', 'general']
    ];

    foreach ($defaultSettings as $setting) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)");
        $stmt->execute($setting);
    }

    // Add default meta tags if none exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM meta_tags");
    if ($stmt->fetchColumn() == 0) {
        echo "<p>No meta tags found. Adding default meta tags for tools and pages...</p>";
        
        $defaultMetaTags = [
            [
                'page_path' => '/',
                'page_name' => 'Homepage',
                'title' => 'CompressBytes - Free Online File Compression Tools',
                'description' => 'Compress images, PDFs and other files online for free. Optimize your files while maintaining quality with our easy-to-use tools.',
                'keywords' => 'file compression, image compression, pdf compression, online tools, compress files',
                'og_title' => 'CompressBytes - Online File Compression Tools',
                'og_description' => 'Free online tools to compress and optimize your files while maintaining quality.'
            ],
            [
                'page_path' => '/tools/compress-png',
                'page_name' => 'PNG Compression',
                'title' => 'Free PNG Compressor - Optimize PNG Images Online',
                'description' => 'Compress PNG images online for free. Reduce PNG file size while maintaining transparency and quality.',
                'keywords' => 'png compression, compress png, optimize png, reduce png size',
                'og_title' => 'Free Online PNG Compression Tool',
                'og_description' => 'Optimize your PNG images while preserving quality and transparency. Free online tool.'
            ],
            [
                'page_path' => '/tools/compress-jpg',
                'page_name' => 'JPG Compression',
                'title' => 'Free JPG Compressor - Optimize JPEG Images Online',
                'description' => 'Compress JPG/JPEG images online for free. Reduce file size while maintaining image quality.',
                'keywords' => 'jpg compression, jpeg compression, compress jpg, optimize jpeg',
                'og_title' => 'Free Online JPG Compression Tool',
                'og_description' => 'Optimize your JPEG images while preserving quality. Free online compression tool.'
            ],
            [
                'page_path' => '/tools/compress-pdf',
                'page_name' => 'PDF Compression',
                'title' => 'Free PDF Compressor - Reduce PDF File Size Online',
                'description' => 'Compress PDF files online for free. Reduce PDF size while maintaining document quality and formatting.',
                'keywords' => 'pdf compression, compress pdf, reduce pdf size, optimize pdf',
                'og_title' => 'Free Online PDF Compression Tool',
                'og_description' => 'Reduce PDF file size while maintaining quality. Free online compression tool.'
            ],
            [
                'page_path' => '/tools',
                'page_name' => 'All Tools',
                'title' => 'Free Online File Compression Tools - CompressBytes',
                'description' => 'Explore our collection of free online file compression tools. Compress images, PDFs, and more.',
                'keywords' => 'compression tools, online tools, file optimization, compress files',
                'og_title' => 'Free File Compression Tools',
                'og_description' => 'Collection of free online tools to compress and optimize your files.'
            ],
            [
                'page_path' => '/contact',
                'page_name' => 'Contact Us',
                'title' => 'Contact CompressBytes - Get Support',
                'description' => 'Contact our support team for help with our file compression tools.',
                'keywords' => 'contact, support, help, compression tools support',
                'og_title' => 'Contact CompressBytes Support',
                'og_description' => 'Get help with our file compression tools. Contact our support team.'
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO meta_tags 
            (page_path, page_name, title, description, keywords, og_title, og_description) 
            VALUES 
            (:page_path, :page_name, :title, :description, :keywords, :og_title, :og_description)");

        foreach ($defaultMetaTags as $tag) {
            try {
                $stmt->execute($tag);
                echo "<p style='color: green;'>✅ Added meta tags for: {$tag['page_name']}</p>";
            } catch (PDOException $e) {
                echo "<p style='color: orange;'>⚠️ Failed to add meta tags for {$tag['page_name']}: {$e->getMessage()}</p>";
            }
        }
    } else {
        echo "<p style='color: green;'>✅ Meta tags already exist in the database.</p>";
    }

    // Create default admin user if not exists
    $defaultAdmin = [
        'username' => 'admin',
        'email' => 'admin@compressbytes.com',
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
    $stmt->execute($defaultAdmin);

    echo "<h2>Installation Complete!</h2>";
    echo "<p style='color: green;'>✅ Your website is ready to use.</p>";
    echo "<p>You can now:</p>";
    echo "<ul>
            <li><a href='/CompressBytes/'>Go to the homepage</a></li>
            <li><a href='/CompressBytes/admin/login.php'>Log in to the admin panel</a> (use 'admin' / 'admin123')</li>
            <li><a href='/CompressBytes/admin/meta_tags.php'>Manage your meta tags</a></li>
          </ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    
    if (strpos($e->getMessage(), "Access denied") !== false) {
        echo "<p>Please check your MySQL username and password in the database configuration.</p>";
    }
    
    if (strpos($e->getMessage(), "Unknown database") !== false) {
        echo "<p>The database does not exist. Make sure it's created or you have permissions to create it.</p>";
    }
}

// After successful setup, create lock file with error handling
if (!file_exists(__DIR__ . '/setup.lock')) {
    try {
        if (@file_put_contents(__DIR__ . '/setup.lock', date('Y-m-d H:i:s')) === false) {
            echo "<div style='background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; margin: 20px 0; border-radius: 4px;'>
                <h3 style='color: #856404; margin-top: 0;'>⚠️ Warning: Could not create lock file</h3>
                <p>Please manually secure your installation by either:</p>
                <ol>
                    <li>Creating a file named 'setup.lock' in the CompressBytes directory, OR</li>
                    <li>Renaming/removing this setup file after completion</li>
                </ol>
                <p>Command to create lock file:</p>
                <code style='background: #f8f9fa; padding: 8px; display: block; margin: 10px 0;'>
                    touch " . __DIR__ . "/setup.lock
                </code>
                <p>Command to set proper permissions:</p>
                <code style='background: #f8f9fa; padding: 8px; display: block; margin: 10px 0;'>
                    chmod 644 " . __DIR__ . "/setup.lock
                </code>
            </div>";
        } else {
            echo "<p style='color: green;'>✅ Lock file created successfully.</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Warning: " . $e->getMessage() . "</p>";
    }
}
?>

<style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        line-height: 1.6;
        margin: 0;
        padding: 20px;
        color: #333;
        max-width: 1000px;
        margin: 0 auto;
    }
    h1 {
        color: #2563EB;
        margin-bottom: 10px;
    }
    h2 {
        color: #1E40AF;
        margin-top: 30px;
        padding-bottom: 5px;
        border-bottom: 1px solid #E5E7EB;
    }
    p {
        margin: 10px 0;
    }
    a {
        color: #2563EB;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
    ul {
        margin: 15px 0;
    }
    li {
        margin: 8px 0;
    }
</style>

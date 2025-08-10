<?php
/**
 * Database Setup Script for Stickman Guessing Game
 * Run this script once to create the database and table
 */

// Database connection parameters (before database creation)
$host = 'localhost';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is empty

try {
    // Connect to MySQL server (without specifying database)
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "<h2>🎯 Stickman Game Database Setup</h2>";
    echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; background: #f5f5f5; border-radius: 10px;'>";
    
    // Create database
    $dbName = 'stickman_game';
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✅ Database '$dbName' created successfully (or already exists)</p>";
    
    // Select the database
    $pdo->exec("USE `$dbName`");
    
    // Create games table
    $createTableSQL = "
        CREATE TABLE IF NOT EXISTS `games` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `secret_code` varchar(10) NOT NULL,
            `word` varchar(50) NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `secret_code` (`secret_code`),
            KEY `created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    $pdo->exec($createTableSQL);
    echo "<p>✅ Table 'games' created successfully (or already exists)</p>";
    
    // Create indexes for better performance
    $indexSQL = [
        "CREATE INDEX IF NOT EXISTS idx_secret_code ON games(secret_code)",
        "CREATE INDEX IF NOT EXISTS idx_created_at ON games(created_at)"
    ];
    
    foreach ($indexSQL as $sql) {
        try {
            $pdo->exec($sql);
        } catch (PDOException $e) {
            // Index might already exist, continue
        }
    }
    echo "<p>✅ Database indexes created successfully</p>";
    
    // Insert sample data for testing (optional)
    $sampleDataSQL = "
        INSERT IGNORE INTO `games` (`secret_code`, `word`, `created_at`) VALUES
        ('TEST01', 'hello', NOW()),
        ('TEST02', 'world', NOW()),
        ('TEST03', 'stickman', NOW())
    ";
    
    $pdo->exec($sampleDataSQL);
    echo "<p>✅ Sample test data inserted (codes: TEST01, TEST02, TEST03)</p>";
    
    // Show table structure
    $columns = $pdo->query("DESCRIBE games")->fetchAll();
    echo "<h3>📋 Table Structure:</h3>";
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #333; color: white;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "<td>{$column['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Show current games count
    $count = $pdo->query("SELECT COUNT(*) as count FROM games")->fetch();
    echo "<p>📊 Current games in database: <strong>{$count['count']}</strong></p>";
    
    echo "<h3>🚀 Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Make sure XAMPP Apache and MySQL services are running</li>";
    echo "<li>Place all PHP files in your XAMPP htdocs folder (e.g., htdocs/stickman/)</li>";
    echo "<li>Access admin.html via: <code>http://localhost/stickman/admin.html</code></li>";
    echo "<li>Access user.html via: <code>http://localhost/stickman/user.html</code></li>";
    echo "<li>Test with sample codes: TEST01, TEST02, TEST03</li>";
    echo "</ol>";
    
    echo "<h3>🔧 Configuration:</h3>";
    echo "<p>Database Host: <code>$host</code></p>";
    echo "<p>Database Name: <code>$dbName</code></p>";
    echo "<p>Username: <code>$username</code></p>";
    echo "<p>Password: <code>" . (empty($password) ? '(empty)' : '***') . "</code></p>";
    
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div style='color: red; font-family: Arial, sans-serif; margin: 20px; padding: 20px; background: #ffe6e6; border: 1px solid #ff0000; border-radius: 5px;'>";
    echo "<h3>❌ Database Setup Failed</h3>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<h4>Common Solutions:</h4>";
    echo "<ul>";
    echo "<li>Make sure XAMPP MySQL service is running</li>";
    echo "<li>Check if MySQL is running on port 3306</li>";
    echo "<li>Verify username and password in db_config.php</li>";
    echo "<li>Try restarting XAMPP services</li>";
    echo "</ul>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Stickman Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            color: #64ffda;
            padding: 30px;
            text-align: center;
        }
        
        .content {
            padding: 30px;
        }
        
        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        
        table {
            width: 100%;
            margin: 20px 0;
        }
        
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        th {
            background: #333;
            color: white;
        }
        
        .success {
            color: #28a745;
            font-weight: bold;
        }
        
        .nav-links {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .nav-links a {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #64ffda 0%, #4ecdc4 100%);
            color: #0a192f;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.3s ease;
        }
        
        .nav-links a:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 Stickman Game Database Setup</h1>
            <p>XAMPP + PHP + MySQL Backend Configuration</p>
        </div>
        <div class="content">
            <!-- PHP output appears here -->
            
            <div class="nav-links">
                <a href="admin.html">🔧 Admin Panel</a>
                <a href="user.html">🎮 Player Interface</a>
                <a href="http://localhost/phpmyadmin" target="_blank">🗄️ phpMyAdmin</a>
            </div>
        </div>
    </div>
</body>
</html>

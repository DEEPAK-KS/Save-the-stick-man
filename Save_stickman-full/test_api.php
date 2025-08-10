<?php
/**
 * API Test Page
 * Simple test interface to verify the backend is working
 */

require_once 'db_config.php';

// Handle CORS
GameUtils::handleCORS();

$message = '';
$messageType = 'info';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();
        
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'create_test_game':
                    $word = $_POST['test_word'] ?? 'test';
                    $validation = GameUtils::validateWord($word);
                    
                    if ($validation['valid']) {
                        $code = GameUtils::generateSecretCode(6);
                        $sql = "INSERT INTO games (secret_code, word, created_at) VALUES (?, ?, NOW())";
                        $db->execute($sql, [$code, $validation['word']]);
                        
                        $message = "Test game created! Code: <strong>$code</strong> Word: <strong>{$validation['word']}</strong>";
                        $messageType = 'success';
                    } else {
                        $message = $validation['message'];
                        $messageType = 'error';
                    }
                    break;
                    
                case 'cleanup_games':
                    $db->cleanupExpiredGames(0); // Clean all games
                    $message = "All games cleaned up successfully!";
                    $messageType = 'success';
                    break;
                    
                case 'test_connection':
                    $count = $db->fetchOne("SELECT COUNT(*) as count FROM games");
                    $message = "Database connection successful! Current games: {$count['count']}";
                    $messageType = 'success';
                    break;
            }
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $messageType = 'error';
    }
}

// Get current games
try {
    $db = new Database();
    $games = $db->fetchAll("SELECT * FROM games ORDER BY created_at DESC LIMIT 10");
} catch (Exception $e) {
    $games = [];
    if (empty($message)) {
        $message = "Database connection failed: " . $e->getMessage();
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Test - Stickman Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            color: #e0e6ed;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(30, 30, 50, 0.95);
            border-radius: 15px;
            padding: 30px;
            border: 1px solid rgba(100, 255, 218, 0.2);
        }
        
        h1 {
            color: #64ffda;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .section {
            background: rgba(20, 20, 40, 0.6);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }
        
        .section h3 {
            color: #64ffda;
            margin-bottom: 15px;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .message.success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.5);
            color: #86efac;
        }
        
        .message.error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #fca5a5;
        }
        
        .message.info {
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.5);
            color: #93c5fd;
        }
        
        button {
            background: linear-gradient(135deg, #64ffda 0%, #4ecdc4 100%);
            color: #0a192f;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin: 5px;
        }
        
        button:hover {
            transform: translateY(-1px);
        }
        
        input[type="text"] {
            background: rgba(20, 20, 40, 0.8);
            border: 2px solid rgba(100, 255, 218, 0.3);
            border-radius: 8px;
            color: #e0e6ed;
            padding: 8px 12px;
            margin: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid rgba(100, 255, 218, 0.2);
        }
        
        th {
            background: rgba(100, 255, 218, 0.1);
            color: #64ffda;
        }
        
        .nav-links {
            text-align: center;
            margin: 30px 0;
        }
        
        .nav-links a {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #8892b0 0%, #64748b 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .nav-links a:hover {
            transform: translateY(-2px);
        }
        
        code {
            background: rgba(100, 255, 218, 0.1);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 API Test Interface</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="section">
            <h3>🔧 Database Operations</h3>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="test_connection">
                <button type="submit">Test Database Connection</button>
            </form>
            
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="cleanup_games">
                <button type="submit">Clean Up All Games</button>
            </form>
        </div>
        
        <div class="section">
            <h3>🎮 Create Test Game</h3>
            <form method="POST">
                <input type="hidden" name="action" value="create_test_game">
                <input type="text" name="test_word" placeholder="Enter test word" value="hello">
                <button type="submit">Create Test Game</button>
            </form>
        </div>
        
        <div class="section">
            <h3>📊 Current Games (Last 10)</h3>
            <?php if (empty($games)): ?>
                <p>No games found in database.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Secret Code</th>
                        <th>Word</th>
                        <th>Created At</th>
                        <th>Age (Hours)</th>
                    </tr>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($game['id']); ?></td>
                            <td><code><?php echo htmlspecialchars($game['secret_code']); ?></code></td>
                            <td><?php echo htmlspecialchars($game['word']); ?></td>
                            <td><?php echo htmlspecialchars($game['created_at']); ?></td>
                            <td><?php 
                                $created = new DateTime($game['created_at']);
                                $now = new DateTime();
                                $diff = $now->diff($created);
                                echo $diff->h + ($diff->days * 24);
                            ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <h3>📋 Setup Instructions</h3>
            <ol>
                <li>Make sure XAMPP Apache and MySQL services are running</li>
                <li>Run <code>setup_database.php</code> to create the database</li>
                <li>Place all files in your XAMPP htdocs folder</li>
                <li>Access via: <code>http://localhost/stickman/</code></li>
                <li>Test the API endpoints using this page</li>
            </ol>
        </div>
        
        <div class="nav-links">
            <a href="setup_database.php">🗄️ Setup Database</a>
            <a href="admin.html">🔧 Admin Panel</a>
            <a href="user.html">🎮 Player Interface</a>
            <a href="http://localhost/phpmyadmin" target="_blank">📊 phpMyAdmin</a>
        </div>
    </div>
</body>
</html>

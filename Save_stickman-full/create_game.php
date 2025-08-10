<?php
/**
 * Create Game API Endpoint
 * Handles game creation requests from admin.html
 */

require_once 'db_config.php';

// Handle CORS preflight requests
GameUtils::handleCORS();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    GameUtils::sendJsonResponse([
        'success' => false,
        'message' => 'Only POST requests are allowed'
    ], 405);
}

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        GameUtils::sendJsonResponse([
            'success' => false,
            'message' => 'Invalid JSON input'
        ], 400);
    }
    
    // Validate word input
    $word = $input['word'] ?? '';
    $validation = GameUtils::validateWord($word);
    
    if (!$validation['valid']) {
        GameUtils::sendJsonResponse([
            'success' => false,
            'message' => $validation['message']
        ], 400);
    }
    
    $word = $validation['word'];
    
    // Initialize database
    $db = new Database();
    
    // Clean up expired games (older than 24 hours)
    $db->cleanupExpiredGames(24);
    
    // Generate unique secret code
    $maxAttempts = 10;
    $attempts = 0;
    $secretCode = null;
    
    do {
        $secretCode = GameUtils::generateSecretCode(6);
        $existing = $db->fetchOne(
            "SELECT id FROM games WHERE secret_code = ?",
            [$secretCode]
        );
        $attempts++;
    } while ($existing && $attempts < $maxAttempts);
    
    if ($attempts >= $maxAttempts) {
        GameUtils::sendJsonResponse([
            'success' => false,
            'message' => 'Unable to generate unique code. Please try again.'
        ], 500);
    }
    
    // Insert new game into database
    $sql = "INSERT INTO games (secret_code, word, created_at) VALUES (?, ?, NOW())";
    $db->execute($sql, [$secretCode, $word]);
    
    $gameId = $db->lastInsertId();
    
    // Log successful creation
    error_log("Game created: ID=$gameId, Code=$secretCode, Word=$word");
    
    // Return success response
    GameUtils::sendJsonResponse([
        'success' => true,
        'message' => 'Game created successfully',
        'data' => [
            'secret_code' => $secretCode,
            'game_id' => $gameId,
            'expires_in_hours' => 24
        ]
    ]);
    
} catch (Exception $e) {
    // Log error
    error_log("Create game error: " . $e->getMessage());
    
    // Return error response
    GameUtils::sendJsonResponse([
        'success' => false,
        'message' => 'Failed to create game. Please try again.'
    ], 500);
}
?>

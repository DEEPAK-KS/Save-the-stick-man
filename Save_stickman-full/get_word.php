<?php
/**
 * Get Word API Endpoint
 * Handles game retrieval requests from user.html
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
    
    // Validate secret code input
    $secretCode = $input['secret_code'] ?? '';
    $validation = GameUtils::validateSecretCode($secretCode);
    
    if (!$validation['valid']) {
        GameUtils::sendJsonResponse([
            'success' => false,
            'message' => $validation['message']
        ], 400);
    }
    
    $secretCode = $validation['code'];
    
    // Initialize database
    $db = new Database();
    
    // Clean up expired games first
    $db->cleanupExpiredGames(24);
    
    // Look for the game with the secret code
    $sql = "
        SELECT id, word, created_at,
               TIMESTAMPDIFF(HOUR, created_at, NOW()) as hours_old
        FROM games 
        WHERE secret_code = ? 
        AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ";
    
    $game = $db->fetchOne($sql, [$secretCode]);
    
    if (!$game) {
        GameUtils::sendJsonResponse([
            'success' => false,
            'message' => 'Invalid or expired game code. Please check with the admin.'
        ], 404);
    }
    
    // Calculate remaining time
    $hoursRemaining = 24 - $game['hours_old'];
    $minutesRemaining = ($hoursRemaining * 60) % 60;
    
    // Log successful retrieval (without exposing the word)
    error_log("Game retrieved: ID={$game['id']}, Code=$secretCode, Hours old={$game['hours_old']}");
    
    // Return success response with game data
    GameUtils::sendJsonResponse([
        'success' => true,
        'message' => 'Game found successfully',
        'data' => [
            'word' => $game['word'],
            'game_id' => $game['id'],
            'created_at' => $game['created_at'],
            'hours_remaining' => max(0, $hoursRemaining),
            'word_length' => strlen($game['word'])
        ]
    ]);
    
} catch (Exception $e) {
    // Log error
    error_log("Get word error: " . $e->getMessage());
    
    // Return error response
    GameUtils::sendJsonResponse([
        'success' => false,
        'message' => 'Failed to retrieve game. Please try again.'
    ], 500);
}
?>

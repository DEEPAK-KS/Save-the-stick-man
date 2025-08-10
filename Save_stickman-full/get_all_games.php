<?php
/**
 * Get All Games API Endpoint
 * Returns all active games with their secret codes and words
 */

// Include database configuration
require_once 'db_config.php';

// Handle CORS preflight requests
GameUtils::handleCORS();

// Set content type
header('Content-Type: application/json');

try {
    // Initialize database connection
    $db = new Database();
    
    // Clean up expired games first (optional)
    $db->cleanupExpiredGames(24);
    
    // Get all active games
    $sql = "SELECT id, secret_code, word, created_at 
            FROM games 
            ORDER BY created_at DESC";
    
    $games = $db->fetchAll($sql);
    
    if ($games) {
        // Format the response data
        $formattedGames = [];
        
        foreach ($games as $game) {
            $createdAt = new DateTime($game['created_at']);
            $now = new DateTime();
            $interval = $now->diff($createdAt);
            
            // Calculate hours remaining (24 hour expiry)
            $hoursElapsed = ($interval->days * 24) + $interval->h + ($interval->i / 60);
            $hoursRemaining = max(0, 24 - $hoursElapsed);
            
            $formattedGames[] = [
                'id' => (int)$game['id'],
                'secret_code' => $game['secret_code'],
                'word' => $game['word'],
                'created_at' => $game['created_at'],
                'hours_remaining' => round($hoursRemaining, 1),
                'is_expired' => $hoursRemaining <= 0
            ];
        }
        
        GameUtils::sendJsonResponse([
            'success' => true,
            'message' => 'Games retrieved successfully',
            'data' => $formattedGames,
            'total_games' => count($formattedGames)
        ]);
        
    } else {
        GameUtils::sendJsonResponse([
            'success' => true,
            'message' => 'No games found',
            'data' => [],
            'total_games' => 0
        ]);
    }
    
} catch (Exception $e) {
    error_log("Get all games error: " . $e->getMessage());
    
    GameUtils::sendJsonResponse([
        'success' => false,
        'message' => 'Failed to retrieve games',
        'error' => $e->getMessage()
    ], 500);
}
?>

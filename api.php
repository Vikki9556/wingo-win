<?php
require_once 'config.php';
require_once 'functions.php';

// Set JSON header
header('Content-Type: application/json');

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Demo user ID (in production, use proper authentication)
$userId = 1;

switch ($action) {
    case 'create_session':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $ratePerMb = $data['rate_per_mb'] ?? 1.70;
            $speedMbs = $data['speed_mbs'] ?? 5.0;
            $targetMb = $data['target_mb'] ?? 500;
            $updateInterval = $data['update_interval'] ?? 250;
            
            $result = createSession($userId, $ratePerMb, $speedMbs, $targetMb, $updateInterval);
            jsonResponse($result);
        }
        break;
    
    case 'get_session':
        if ($method === 'GET') {
            $session = getActiveSession($userId);
            if ($session) {
                jsonResponse(['success' => true, 'session' => $session]);
            } else {
                jsonResponse(['success' => false, 'message' => 'No active session']);
            }
        }
        break;
    
    case 'start_session':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $sessionId = $data['session_id'] ?? 0;
            
            if (startSession($sessionId)) {
                jsonResponse(['success' => true, 'message' => 'Session started']);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to start session']);
            }
        }
        break;
    
    case 'pause_session':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $sessionId = $data['session_id'] ?? 0;
            
            if (pauseSession($sessionId)) {
                jsonResponse(['success' => true, 'message' => 'Session paused']);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to pause session']);
            }
        }
        break;
    
    case 'stop_session':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $sessionId = $data['session_id'] ?? 0;
            
            $result = stopSession($sessionId);
            jsonResponse($result);
        }
        break;
    
    case 'reset_session':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $sessionId = $data['session_id'] ?? 0;
            
            if (resetSession($sessionId)) {
                jsonResponse(['success' => true, 'message' => 'Session reset']);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to reset session']);
            }
        }
        break;
    
    case 'update_progress':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $sessionId = $data['session_id'] ?? 0;
            $elapsedMs = $data['elapsed_ms'] ?? 0;
            
            $result = calculateProgress($sessionId, $elapsedMs);
            jsonResponse($result);
        }
        break;
    
    case 'update_settings':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $sessionId = $data['session_id'] ?? 0;
            $ratePerMb = $data['rate_per_mb'] ?? 1.70;
            $speedMbs = $data['speed_mbs'] ?? 5.0;
            $targetMb = $data['target_mb'] ?? 500;
            $updateInterval = $data['update_interval'] ?? 250;
            
            if (updateSessionSettings($sessionId, $ratePerMb, $speedMbs, $targetMb, $updateInterval)) {
                jsonResponse(['success' => true, 'message' => 'Settings updated']);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to update settings']);
            }
        }
        break;
    
    case 'get_balance':
        if ($method === 'GET') {
            $balance = getUserBalance($userId);
            jsonResponse(['success' => true, 'balance' => $balance]);
        }
        break;
    
    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>

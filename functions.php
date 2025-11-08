<?php
require_once 'config.php';

// Generate Random Session ID
function generateSessionId() {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $sessionId = '';
    for ($i = 0; $i < 4; $i++) {
        $sessionId .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $sessionId;
}

// Create New Session
function createSession($userId, $ratePerMb, $speedMbs, $targetMb, $updateInterval = 250) {
    $conn = getDBConnection();
    $sessionId = generateSessionId();
    
    // Check if session ID already exists
    $checkStmt = $conn->prepare("SELECT id FROM sessions WHERE session_id = ?");
    $checkStmt->bind_param("s", $sessionId);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        $sessionId = generateSessionId(); // Generate new one if exists
    }
    $checkStmt->close();
    
    $stmt = $conn->prepare("INSERT INTO sessions (user_id, session_id, rate_per_mb, speed_mbs, target_mb, update_interval) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdddi", $userId, $sessionId, $ratePerMb, $speedMbs, $targetMb, $updateInterval);
    
    if ($stmt->execute()) {
        $insertId = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return ['success' => true, 'session_id' => $sessionId, 'id' => $insertId];
    }
    
    $stmt->close();
    $conn->close();
    return ['success' => false, 'message' => 'Failed to create session'];
}

// Get Active Session
function getActiveSession($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM sessions WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $session = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $session;
}

// Update Session
function updateSession($sessionId, $data) {
    $conn = getDBConnection();
    
    $updates = [];
    $types = '';
    $values = [];
    
    foreach ($data as $key => $value) {
        $updates[] = "$key = ?";
        if (is_int($value)) {
            $types .= 'i';
        } elseif (is_float($value)) {
            $types .= 'd';
        } else {
            $types .= 's';
        }
        $values[] = $value;
    }
    
    $values[] = $sessionId;
    $types .= 'i';
    
    $sql = "UPDATE sessions SET " . implode(', ', $updates) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    
    return $success;
}

// Start Session
function startSession($sessionId) {
    $data = [
        'status' => 'running',
        'start_time' => date('Y-m-d H:i:s')
    ];
    return updateSession($sessionId, $data);
}

// Pause Session
function pauseSession($sessionId) {
    $data = ['status' => 'paused'];
    return updateSession($sessionId, $data);
}

// Stop Session and Withdraw
function stopSession($sessionId) {
    $conn = getDBConnection();
    
    // Get session details
    $stmt = $conn->prepare("SELECT * FROM sessions WHERE id = ?");
    $stmt->bind_param("i", $sessionId);
    $stmt->execute();
    $session = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$session) {
        $conn->close();
        return ['success' => false, 'message' => 'Session not found'];
    }
    
    // Update session status
    $updateStmt = $conn->prepare("UPDATE sessions SET status = 'stopped', end_time = NOW() WHERE id = ?");
    $updateStmt->bind_param("i", $sessionId);
    $updateStmt->execute();
    $updateStmt->close();
    
    // Add earnings to user balance
    $balanceStmt = $conn->prepare("UPDATE users SET balance = balance + ?, total_earnings = total_earnings + ? WHERE id = ?");
    $balanceStmt->bind_param("ddi", $session['earnings'], $session['earnings'], $session['user_id']);
    $balanceStmt->execute();
    $balanceStmt->close();
    
    // Create transaction record
    $transStmt = $conn->prepare("INSERT INTO transactions (user_id, session_id, amount, data_mb, transaction_type) VALUES (?, ?, ?, ?, 'earning')");
    $transStmt->bind_param("iidd", $session['user_id'], $sessionId, $session['earnings'], $session['data_sold']);
    $transStmt->execute();
    $transStmt->close();
    
    $conn->close();
    return ['success' => true, 'earnings' => $session['earnings']];
}

// Reset Session
function resetSession($sessionId) {
    $data = [
        'data_sold' => 0,
        'earnings' => 0,
        'progress' => 0,
        'status' => 'stopped',
        'elapsed_time' => 0,
        'start_time' => null,
        'end_time' => null
    ];
    return updateSession($sessionId, $data);
}

// Calculate Progress
function calculateProgress($sessionId, $elapsedMs) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM sessions WHERE id = ?");
    $stmt->bind_param("i", $sessionId);
    $stmt->execute();
    $session = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$session || $session['status'] !== 'running') {
        $conn->close();
        return ['success' => false, 'message' => 'Session not running'];
    }
    
    // Calculate data sold based on speed and elapsed time
    $elapsedSeconds = $elapsedMs / 1000;
    $dataSoldIncrement = ($session['speed_mbs'] * $elapsedSeconds);
    $newDataSold = min($session['data_sold'] + $dataSoldIncrement, $session['target_mb']);
    
    // Calculate earnings
    $newEarnings = $newDataSold * $session['rate_per_mb'];
    
    // Calculate progress percentage
    $progress = ($newDataSold / $session['target_mb']) * 100;
    
    // Update elapsed time
    $newElapsedTime = $session['elapsed_time'] + $elapsedMs;
    
    // Update session
    $updateStmt = $conn->prepare("UPDATE sessions SET data_sold = ?, earnings = ?, progress = ?, elapsed_time = ? WHERE id = ?");
    $updateStmt->bind_param("dddii", $newDataSold, $newEarnings, $progress, $newElapsedTime, $sessionId);
    $updateStmt->execute();
    $updateStmt->close();
    
    // Check if target reached
    if ($newDataSold >= $session['target_mb']) {
        $completeStmt = $conn->prepare("UPDATE sessions SET status = 'completed' WHERE id = ?");
        $completeStmt->bind_param("i", $sessionId);
        $completeStmt->execute();
        $completeStmt->close();
    }
    
    $conn->close();
    
    return [
        'success' => true,
        'data_sold' => round($newDataSold, 2),
        'earnings' => round($newEarnings, 2),
        'progress' => round($progress, 2),
        'elapsed_time' => $newElapsedTime,
        'completed' => $newDataSold >= $session['target_mb']
    ];
}

// Get User Balance
function getUserBalance($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT balance, total_earnings FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $result;
}

// Update Session Settings
function updateSessionSettings($sessionId, $ratePerMb, $speedMbs, $targetMb, $updateInterval) {
    $data = [
        'rate_per_mb' => $ratePerMb,
        'speed_mbs' => $speedMbs,
        'target_mb' => $targetMb,
        'update_interval' => $updateInterval
    ];
    return updateSession($sessionId, $data);
}
?>

<?php
require_once 'database.php';

function authenticate() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';
    
    if (empty($authHeader)) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Token required']);
        exit;
    }
    
    $token = str_replace('Bearer ', '', $authHeader);
    $db = Database::getInstance()->getConnection();
    
    $stmt = $db->prepare("SELECT * FROM auth_tokens WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    $authToken = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$authToken) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired token']);
        exit;
    }
    
    return $authToken['user_id'];
}

function generateToken($userId) {
    $token = bin2hex(random_bytes(32));
    $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO auth_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $token, $expiresAt]);
    
    return $token;
}

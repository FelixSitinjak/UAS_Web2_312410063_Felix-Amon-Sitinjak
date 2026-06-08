<?php
require_once '../auth.php';
require_once '../database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

// Simple routing based on URL
$requestUri = $_SERVER['REQUEST_URI'];
if (strpos($requestUri, '/auth/login') !== false || $method === 'POST' && empty($_GET)) {
    // Login endpoint
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $token = generateToken($user['id']);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Login successful',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
    }
} elseif (strpos($requestUri, '/auth/logout') !== false) {
    // Logout endpoint
    $userId = authenticate();
    
    $headers = getallheaders();
    $token = str_replace('Bearer ', '', $headers['Authorization'] ?? '');
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("DELETE FROM auth_tokens WHERE token = ?");
    $stmt->execute([$token]);
    
    echo json_encode(['status' => 'success', 'message' => 'Logout successful']);
}

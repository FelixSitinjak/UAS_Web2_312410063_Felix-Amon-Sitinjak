<?php
require_once '../auth.php';
require_once '../database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getInstance()->getConnection();

if ($method === 'GET') {
    $stmt = $db->query("
        SELECT sh.*, p.name as product_name, p.sku 
        FROM stock_history sh 
        JOIN products p ON sh.product_id = p.id 
        ORDER BY sh.created_at DESC
    ");
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $history]);
} elseif ($method === 'POST') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Get current stock
    $stmt = $db->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$data['product_id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Product not found']);
        exit;
    }
    
    // Calculate new stock
    if ($data['type'] === 'in') {
        $newStock = $product['stock'] + $data['quantity'];
    } else {
        $newStock = $product['stock'] - $data['quantity'];
        if ($newStock < 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Insufficient stock']);
            exit;
        }
    }
    
    // Update product stock
    $stmt = $db->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$newStock, $data['product_id']]);
    
    // Create stock history
    $stmt = $db->prepare("INSERT INTO stock_history (product_id, type, quantity, reference, notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['product_id'],
        $data['type'],
        $data['quantity'],
        $data['reference'] ?? null,
        $data['notes'] ?? null
    ]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Stock history created',
        'data' => ['id' => $db->lastInsertId()]
    ]);
}

<?php
require_once '../auth.php';
require_once '../database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getInstance()->getConnection();

if ($method === 'GET') {
    $stmt = $db->query("
        SELECT p.*, c.name as category_name, s.name as supplier_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN suppliers s ON p.supplier_id = s.id 
        ORDER BY p.id DESC
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $products]);
} elseif ($method === 'POST') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $db->prepare("
        INSERT INTO products (name, sku, category_id, supplier_id, description, stock, min_stock, price) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['name'],
        $data['sku'],
        $data['category_id'] ?? null,
        $data['supplier_id'] ?? null,
        $data['description'] ?? null,
        $data['stock'] ?? 0,
        $data['min_stock'] ?? 5,
        $data['price']
    ]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Product created',
        'data' => ['id' => $db->lastInsertId()]
    ]);
} elseif ($method === 'PUT') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'] ?? null;
    
    $stmt = $db->prepare("
        UPDATE products 
        SET name = ?, sku = ?, category_id = ?, supplier_id = ?, description = ?, stock = ?, min_stock = ?, price = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $data['name'],
        $data['sku'],
        $data['category_id'] ?? null,
        $data['supplier_id'] ?? null,
        $data['description'] ?? null,
        $data['stock'],
        $data['min_stock'],
        $data['price'],
        $id
    ]);
    
    echo json_encode(['status' => 'success', 'message' => 'Product updated']);
} elseif ($method === 'DELETE') {
    authenticate();
    $id = $_GET['id'] ?? null;
    
    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['status' => 'success', 'message' => 'Product deleted']);
}

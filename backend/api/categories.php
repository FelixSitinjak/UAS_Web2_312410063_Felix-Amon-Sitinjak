<?php
require_once '../auth.php';
require_once '../database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getInstance()->getConnection();

if ($method === 'GET') {
    $stmt = $db->query("SELECT * FROM categories ORDER BY id DESC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $categories]);
} elseif ($method === 'POST') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$data['name'], $data['description'] ?? null]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Category created',
        'data' => ['id' => $db->lastInsertId()]
    ]);
} elseif ($method === 'PUT') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'] ?? null;
    
    $stmt = $db->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
    $stmt->execute([$data['name'], $data['description'] ?? null, $id]);
    
    echo json_encode(['status' => 'success', 'message' => 'Category updated']);
} elseif ($method === 'DELETE') {
    authenticate();
    $id = $_GET['id'] ?? null;
    
    $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['status' => 'success', 'message' => 'Category deleted']);
}

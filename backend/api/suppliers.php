<?php
require_once '../auth.php';
require_once '../database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getInstance()->getConnection();

if ($method === 'GET') {
    $stmt = $db->query("SELECT * FROM suppliers ORDER BY id DESC");
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $suppliers]);
} elseif ($method === 'POST') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $db->prepare("INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['name'],
        $data['contact_person'] ?? null,
        $data['phone'] ?? null,
        $data['email'] ?? null,
        $data['address'] ?? null
    ]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Supplier created',
        'data' => ['id' => $db->lastInsertId()]
    ]);
} elseif ($method === 'PUT') {
    authenticate();
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'] ?? null;
    
    $stmt = $db->prepare("UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, email = ?, address = ? WHERE id = ?");
    $stmt->execute([
        $data['name'],
        $data['contact_person'] ?? null,
        $data['phone'] ?? null,
        $data['email'] ?? null,
        $data['address'] ?? null,
        $id
    ]);
    
    echo json_encode(['status' => 'success', 'message' => 'Supplier updated']);
} elseif ($method === 'DELETE') {
    authenticate();
    $id = $_GET['id'] ?? null;
    
    $stmt = $db->prepare("DELETE FROM suppliers WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['status' => 'success', 'message' => 'Supplier deleted']);
}

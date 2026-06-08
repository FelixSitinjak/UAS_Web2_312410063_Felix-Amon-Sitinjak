<?php
require_once '../database.php';

header('Content-Type: application/json');

$db = Database::getInstance()->getConnection();

// Get total products
$stmt = $db->query("SELECT COUNT(*) as count FROM products");
$totalProducts = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get low stock
$stmt = $db->query("SELECT COUNT(*) as count FROM products WHERE stock <= min_stock");
$lowStock = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get total stock
$stmt = $db->query("SELECT SUM(stock) as total FROM products");
$totalStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

echo json_encode([
    'status' => 'success',
    'data' => [
        'total_products' => (int)$totalProducts,
        'low_stock' => (int)$lowStock,
        'total_stock' => (int)$totalStock
    ]
]);

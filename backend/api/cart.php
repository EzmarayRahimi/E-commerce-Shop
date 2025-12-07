<?php
/**
 * Shopping Cart API
 * Handles cart operations: view, add, update, remove items
 */

require_once '../config/database.php';
require_once '../config/cors.php';

header('Content-Type: application/json');

$conn = getDBConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to access cart']);
    exit();
}

$userId = $_SESSION['user']['id'];
$method = $_SERVER['REQUEST_METHOD'];

/**
 * GET - Retrieve cart items for logged-in user
 */
if ($method === 'GET') {
    try {
        $stmt = $conn->prepare("
            SELECT c.*, p.name, p.price, p.image, p.stock,
                   (c.quantity * p.price) as subtotal
            FROM cart_items c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?
        ");
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll();
        
        // Calculate total
        $total = array_sum(array_column($items, 'subtotal'));
        
        echo json_encode([
            'success' => true,
            'data' => $items,
            'total' => $total
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * POST - Add item to cart
 */
elseif ($method === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Check if product exists and has stock
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$data['product_id']]);
        $product = $stmt->fetch();
        
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit();
        }
        
        if ($product['stock'] < $data['quantity']) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit();
        }
        
        // Check if item already in cart
        $stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $data['product_id']]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update quantity
            $newQuantity = $existing['quantity'] + $data['quantity'];
            $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
            $stmt->execute([$newQuantity, $existing['id']]);
        } else {
            // Insert new item
            $stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $data['product_id'], $data['quantity']]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Item added to cart']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * PUT - Update cart item quantity
 */
elseif ($method === 'PUT') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Verify item belongs to user
        $stmt = $conn->prepare("SELECT product_id FROM cart_items WHERE id = ? AND user_id = ?");
        $stmt->execute([$data['id'], $userId]);
        $item = $stmt->fetch();
        
        if (!$item) {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
            exit();
        }
        
        // Check stock
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$item['product_id']]);
        $product = $stmt->fetch();
        
        if ($product['stock'] < $data['quantity']) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit();
        }
        
        // Update quantity
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $stmt->execute([$data['quantity'], $data['id']]);
        
        echo json_encode(['success' => true, 'message' => 'Cart updated']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * DELETE - Remove item from cart
 */
elseif ($method === 'DELETE') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
        $stmt->execute([$data['id'], $userId]);
        
        echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

?>

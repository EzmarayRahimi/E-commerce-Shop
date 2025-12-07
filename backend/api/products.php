<?php
/**
 * Products API
 * Handles all product-related operations (CRUD)
 */

require_once '../config/database.php';
require_once '../config/cors.php';

// Set JSON response header
header('Content-Type: application/json');

// Get database connection
$conn = getDBConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

/**
 * GET - Retrieve products
 * Can get all products or a single product by ID
 */
if ($method === 'GET') {
    try {
        // Check if requesting a single product
        if (isset($_GET['id'])) {
            $stmt = $conn->prepare("
                SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?
            ");
            $stmt->execute([$_GET['id']]);
            $product = $stmt->fetch();
            
            if ($product) {
                echo json_encode(['success' => true, 'data' => $product]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Product not found']);
            }
        } else {
            // Get all products with optional filters
            $query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
            $params = [];
            
            // Filter by category
            if (isset($_GET['category']) && $_GET['category'] !== '') {
                $query .= " AND p.category_id = ?";
                $params[] = $_GET['category'];
            }
            
            // Search by name
            if (isset($_GET['search']) && $_GET['search'] !== '') {
                $query .= " AND p.name LIKE ?";
                $params[] = '%' . $_GET['search'] . '%';
            }
            
            // Filter featured products
            if (isset($_GET['featured']) && $_GET['featured'] === 'true') {
                $query .= " AND p.featured = 1";
            }
            
            // Add ordering
            $query .= " ORDER BY p.created_at DESC";
            
            // Pagination
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
            $offset = ($page - 1) * $limit;
            
            // Get total count
            $countStmt = $conn->prepare(str_replace("SELECT p.*, c.name as category_name", "SELECT COUNT(*)", $query));
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();
            
            // Get paginated results
            $query .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $conn->prepare($query);
            $stmt->execute($params);
            $products = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => $products,
                'pagination' => [
                    'total' => $total,
                    'page' => $page,
                    'limit' => $limit,
                    'pages' => ceil($total / $limit)
                ]
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * POST - Create new product (Admin only)
 */
elseif ($method === 'POST') {
    // Check if user is admin
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("
            INSERT INTO products (name, description, price, category_id, stock, image, featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category_id'],
            $data['stock'],
            $data['image'] ?? null,
            $data['featured'] ?? false
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Product created successfully',
            'id' => $conn->lastInsertId()
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * PUT - Update existing product (Admin only)
 */
elseif ($method === 'PUT') {
    // Check if user is admin
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("
            UPDATE products 
            SET name = ?, description = ?, price = ?, category_id = ?, stock = ?, image = ?, featured = ?
            WHERE id = ?
        ");
        
        $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category_id'],
            $data['stock'],
            $data['image'] ?? null,
            $data['featured'] ?? false,
            $data['id']
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * DELETE - Remove product (Admin only)
 */
elseif ($method === 'DELETE') {
    // Check if user is admin
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$data['id']]);
        
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

?>

<?php
/**
 * Authentication API
 * Handles user registration, login, logout, and session checking
 */

require_once '../config/database.php';
require_once '../config/cors.php';

header('Content-Type: application/json');

$conn = getDBConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get action from query parameter
$action = $_GET['action'] ?? '';

/**
 * REGISTER - Create new user account
 */
if ($action === 'register') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit();
    }
    
    try {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email already registered']);
            exit();
        }
        
        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$data['name'], $data['email'], $hashedPassword]);
        
        $userId = $conn->lastInsertId();
        
        // Create session
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => 'user'
        ];
        
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful',
            'user' => $_SESSION['user']
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * LOGIN - Authenticate user
 */
elseif ($action === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (empty($data['email']) || empty($data['password'])) {
        echo json_encode(['success' => false, 'message' => 'Email and password are required']);
        exit();
    }
    
    try {
        // Get user by email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        $user = $stmt->fetch();
        
        // Verify password
        if ($user && password_verify($data['password'], $user['password'])) {
            // Create session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'user' => $_SESSION['user']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

/**
 * LOGOUT - End user session
 */
elseif ($action === 'logout') {
    // Destroy session
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logout successful']);
}

/**
 * CHECK - Verify if user is logged in
 */
elseif ($action === 'check') {
    if (isset($_SESSION['user'])) {
        echo json_encode([
            'success' => true,
            'authenticated' => true,
            'user' => $_SESSION['user']
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'authenticated' => false
        ]);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

?>

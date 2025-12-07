<?php
/**
 * Backend Entry Point
 * Simple landing page for the API
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .endpoint {
            background: #f8f9fa;
            padding: 10px;
            margin: 10px 0;
            border-left: 3px solid #007bff;
        }
        code {
            background: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 E-commerce API</h1>
        <p>Backend API is running successfully!</p>
        
        <h2>Available Endpoints:</h2>
        
        <div class="endpoint">
            <strong>Products:</strong> <code>GET /api/products.php</code>
        </div>
        
        <div class="endpoint">
            <strong>Categories:</strong> <code>GET /api/categories.php</code>
        </div>
        
        <div class="endpoint">
            <strong>Authentication:</strong> <code>POST /api/auth.php?action=login</code>
        </div>
        
        <div class="endpoint">
            <strong>Cart:</strong> <code>GET /api/cart.php</code>
        </div>
        
        <div class="endpoint">
            <strong>Upload:</strong> <code>POST /api/upload.php</code>
        </div>
        
        <p style="margin-top: 30px; color: #666;">
            <strong>Note:</strong> Make sure your React frontend is running on <code>http://localhost:3000</code>
        </p>
    </div>
</body>
</html>

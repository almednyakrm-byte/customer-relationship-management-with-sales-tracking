<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'getSales',
    '/create' => 'createSale',
    '/update/:id' => 'updateSale',
    '/delete/:id' => 'deleteSale',
);

// Get route
$matches = array();
$url = $_SERVER['REQUEST_URI'];
preg_match('/\/([a-zA-Z0-9\/]+)$/', $url, $matches);
$route = $matches[1];

// Check if route exists
if (!isset($routes[$route])) {
    http_response_code(404);
    echo json_encode(array('error' => 'Route not found'));
    exit;
}

// Call route function
$func = $routes[$route];
$func();

// Helper function to get sales
function getSales() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM sales');
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($sales);
}

// Helper function to create sale
function createSale() {
    global $pdo;
    // Validate input
    if (!isset($input['customer_name']) || !isset($input['product_name']) || !isset($input['quantity']) || !isset($input['price'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $customer_name = htmlspecialchars($input['customer_name']);
    $product_name = htmlspecialchars($input['product_name']);
    $quantity = htmlspecialchars($input['quantity']);
    $price = htmlspecialchars($input['price']);
    
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Insert sale
    $stmt = $pdo->prepare('INSERT INTO sales (customer_name, product_name, quantity, price) VALUES (:customer_name, :product_name, :quantity, :price)');
    $stmt->bindParam(':customer_name', $customer_name);
    $stmt->bindParam(':product_name', $product_name);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':price', $price);
    $stmt->execute();
    
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sale created successfully'));
}

// Helper function to update sale
function updateSale() {
    global $pdo;
    $id = $_GET['id'];
    
    // Validate input
    if (!isset($input['customer_name']) || !isset($input['product_name']) || !isset($input['quantity']) || !isset($input['price'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $customer_name = htmlspecialchars($input['customer_name']);
    $product_name = htmlspecialchars($input['product_name']);
    $quantity = htmlspecialchars($input['quantity']);
    $price = htmlspecialchars($input['price']);
    
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Update sale
    $stmt = $pdo->prepare('UPDATE sales SET customer_name = :customer_name, product_name = :product_name, quantity = :quantity, price = :price WHERE id = :id');
    $stmt->bindParam(':customer_name', $customer_name);
    $stmt->bindParam(':product_name', $product_name);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sale updated successfully'));
}

// Helper function to delete sale
function deleteSale() {
    global $pdo;
    $id = $_GET['id'];
    
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Delete sale
    $stmt = $pdo->prepare('DELETE FROM sales WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sale deleted successfully'));
}
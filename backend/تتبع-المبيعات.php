<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Define routes for CRUD operations
$routes = [
    'GET' => [
        '/track-sales' => function() {
            return getTrackSales();
        },
        '/track-sales/:id' => function($id) {
            return getTrackSale($id);
        },
    ],
    'POST' => [
        '/track-sales' => function() {
            return createTrackSale();
        },
    ],
    'PUT' => [
        '/track-sales/:id' => function($id) {
            return updateTrackSale($id);
        },
    ],
    'DELETE' => [
        '/track-sales/:id' => function($id) {
            return deleteTrackSale($id);
        },
    ],
];

// Get route and method from URL
$method = $_SERVER['REQUEST_METHOD'];
$route = explode('/', $_SERVER['REQUEST_URI']);
array_shift($route); // Remove empty string
array_shift($route); // Remove 'تتبع-المبيعات.php'

// Get route parameters
$params = [];
foreach ($route as $param) {
    if (strpos($param, ':') === 0) {
        $params[] = substr($param, 1);
    }
}

// Get route and method from routes array
$fullRoute = implode('/', $route);
if (isset($routes[$method][$fullRoute])) {
    $callback = $routes[$method][$fullRoute];
    if (isset($params)) {
        $callback = $callback(...$params);
    } else {
        $callback();
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Helper functions for CRUD operations
function getTrackSales() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM track_sales');
    $stmt->execute();
    $trackSales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200); // OK
    header('Content-Type: application/json');
    echo json_encode($trackSales);
    exit;
}

function getTrackSale($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM track_sales WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $trackSale = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($trackSale) {
        http_response_code(200); // OK
        header('Content-Type: application/json');
        echo json_encode($trackSale);
        exit;
    } else {
        http_response_code(404); // Not Found
        echo json_encode(['error' => 'Track sale not found']);
        exit;
    }
}

function createTrackSale() {
    global $pdo;
    // Validate and sanitize input data
    $inputData = json_decode(file_get_contents('php://input'), true);
    if (empty($inputData)) {
        $inputData = $_POST;
    }
    $name = trim($inputData['name']);
    $description = trim($inputData['description']);
    $price = (float) $inputData['price'];
    $quantity = (int) $inputData['quantity'];

    // Check user role and ID
    if ($userRole !== 'admin') {
        http_response_code(403); // Forbidden
        echo json_encode(['error' => 'Only admins can create track sales']);
        exit;
    }

    // Insert data into database
    $stmt = $pdo->prepare('INSERT INTO track_sales (name, description, price, quantity) VALUES (:name, :description, :price, :quantity)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->execute();
    http_response_code(201); // Created
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Track sale created successfully']);
    exit;
}

function updateTrackSale($id) {
    global $pdo;
    // Validate and sanitize input data
    $inputData = json_decode(file_get_contents('php://input'), true);
    if (empty($inputData)) {
        $inputData = $_POST;
    }
    $name = trim($inputData['name']);
    $description = trim($inputData['description']);
    $price = (float) $inputData['price'];
    $quantity = (int) $inputData['quantity'];

    // Check user role and ID
    if ($userRole !== 'admin') {
        http_response_code(403); // Forbidden
        echo json_encode(['error' => 'Only admins can update track sales']);
        exit;
    }

    // Update data in database
    $stmt = $pdo->prepare('UPDATE track_sales SET name = :name, description = :description, price = :price, quantity = :quantity WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->execute();
    http_response_code(200); // OK
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Track sale updated successfully']);
    exit;
}

function deleteTrackSale($id) {
    global $pdo;
    // Check user role and ID
    if ($userRole !== 'admin') {
        http_response_code(403); // Forbidden
        echo json_encode(['error' => 'Only admins can delete track sales']);
        exit;
    }

    // Delete data from database
    $stmt = $pdo->prepare('DELETE FROM track_sales WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200); // OK
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Track sale deleted successfully']);
    exit;
}
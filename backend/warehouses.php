<?php
require_once 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'You must be logged in to perform this action']);
    exit;
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize the database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize the input
    $warehouse_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if the user is an admin
    if ($warehouse_id && $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to view this warehouse']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM warehouses WHERE id = :id OR :id IS NULL');
    $stmt->bindParam(':id', $warehouse_id);

    // Execute the query
    $stmt->execute();

    // Process the output
    $warehouses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($warehouses);
}

// Handle POST requests
elseif ($method == 'POST') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to create a new warehouse']);
        exit;
    }

    // Get the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $address = filter_var($data['address'] ?? null, FILTER_SANITIZE_STRING);

    // Check if the input is valid
    if (!$name || !$address) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO warehouses (name, address) VALUES (:name, :address)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);

    // Execute the query
    $stmt->execute();

    // Process the output
    $warehouse_id = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $warehouse_id, 'name' => $name, 'address' => $address]);
}

// Handle PUT requests
elseif ($method == 'PUT') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to update this warehouse']);
        exit;
    }

    // Get the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $warehouse_id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $address = filter_var($data['address'] ?? null, FILTER_SANITIZE_STRING);

    // Check if the input is valid
    if (!$warehouse_id || (!$name && !$address)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE warehouses SET name = COALESCE(:name, name), address = COALESCE(:address, address) WHERE id = :id');
    $stmt->bindParam(':id', $warehouse_id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);

    // Execute the query
    $stmt->execute();

    // Process the output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Warehouse updated successfully']);
}

// Handle DELETE requests
elseif ($method == 'DELETE') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to delete this warehouse']);
        exit;
    }

    // Get the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $warehouse_id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if the input is valid
    if (!$warehouse_id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM warehouses WHERE id = :id');
    $stmt->bindParam(':id', $warehouse_id);

    // Execute the query
    $stmt->execute();

    // Process the output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Warehouse deleted successfully']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid request method']);
}
<?php
// Import the database connection file
require_once 'db.php';

// Initialize the database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the user role
$userRole = $_SESSION['user_role'];

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize the input
    $shipmentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if the shipment ID is provided
    if ($shipmentId) {
        // SQL query to retrieve a shipment by ID
        $stmt = $pdo->prepare('SELECT * FROM shipments WHERE id = :id');
        $stmt->bindParam(':id', $shipmentId);
        $stmt->execute();

        // Fetch the shipment data
        $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if the shipment exists
        if ($shipment) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($shipment);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Shipment not found']);
        }
    } else {
        // SQL query to retrieve all shipments
        $stmt = $pdo->prepare('SELECT * FROM shipments');
        $stmt->execute();

        // Fetch all shipments
        $shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($shipments);
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the user is an admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $customerName = filter_var($input['customer_name'] ?? null, FILTER_SANITIZE_STRING);
    $shipmentAddress = filter_var($input['shipment_address'] ?? null, FILTER_SANITIZE_STRING);
    $shipmentStatus = filter_var($input['shipment_status'] ?? null, FILTER_SANITIZE_STRING);

    // Check if the input is valid
    if (!$customerName || !$shipmentAddress || !$shipmentStatus) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query to create a new shipment
    $stmt = $pdo->prepare('INSERT INTO shipments (customer_name, shipment_address, shipment_status) VALUES (:customer_name, :shipment_address, :shipment_status)');
    $stmt->bindParam(':customer_name', $customerName);
    $stmt->bindParam(':shipment_address', $shipmentAddress);
    $stmt->bindParam(':shipment_status', $shipmentStatus);
    $stmt->execute();

    // Get the ID of the newly created shipment
    $shipmentId = $pdo->lastInsertId();

    // Return the created shipment
    $stmt = $pdo->prepare('SELECT * FROM shipments WHERE id = :id');
    $stmt->bindParam(':id', $shipmentId);
    $stmt->execute();

    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode($shipment);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if the user is an admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $shipmentId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $customerName = filter_var($input['customer_name'] ?? null, FILTER_SANITIZE_STRING);
    $shipmentAddress = filter_var($input['shipment_address'] ?? null, FILTER_SANITIZE_STRING);
    $shipmentStatus = filter_var($input['shipment_status'] ?? null, FILTER_SANITIZE_STRING);

    // Check if the input is valid
    if (!$shipmentId || !$customerName || !$shipmentAddress || !$shipmentStatus) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query to update a shipment
    $stmt = $pdo->prepare('UPDATE shipments SET customer_name = :customer_name, shipment_address = :shipment_address, shipment_status = :shipment_status WHERE id = :id');
    $stmt->bindParam(':id', $shipmentId);
    $stmt->bindParam(':customer_name', $customerName);
    $stmt->bindParam(':shipment_address', $shipmentAddress);
    $stmt->bindParam(':shipment_status', $shipmentStatus);
    $stmt->execute();

    // Check if the shipment exists
    $stmt = $pdo->prepare('SELECT * FROM shipments WHERE id = :id');
    $stmt->bindParam(':id', $shipmentId);
    $stmt->execute();

    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($shipment) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($shipment);
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Shipment not found']);
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if the user is an admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get the shipment ID from the input
    $input = json_decode(file_get_contents('php://input'), true);
    $shipmentId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if the shipment ID is valid
    if (!$shipmentId) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query to delete a shipment
    $stmt = $pdo->prepare('DELETE FROM shipments WHERE id = :id');
    $stmt->bindParam(':id', $shipmentId);
    $stmt->execute();

    // Check if the shipment was deleted
    $stmt = $pdo->prepare('SELECT * FROM shipments WHERE id = :id');
    $stmt->bindParam(':id', $shipmentId);
    $stmt->execute();

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Failed to delete shipment']);
    } else {
        http_response_code(204);
        header('Content-Type: application/json');
    }
}
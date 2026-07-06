<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON or POST request
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($input['name']) || !isset($input['description'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request data'));
    exit;
}

// Sanitize input data
$name = trim($input['name']);
$description = trim($input['description']);

// Prepare SQL query
$stmt = $pdo->prepare('
    SELECT * FROM دروس
    WHERE name = :name
');

// Check if course exists
$stmt->execute(['name' => $name]);
$course = $stmt->fetch();

// Handle GET request
if (isset($_GET['id'])) {
    // Check if user is admin or owner
    if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] !== $course['user_id']) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Return course data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($course);
    exit;
}

// Handle POST request
if (isset($_POST['id'])) {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update course data
    $stmt = $pdo->prepare('
        UPDATE دروس
        SET name = :name, description = :description
        WHERE id = :id
    ');
    $stmt->execute(['name' => $name, 'description' => $description, 'id' => $_POST['id']]);

    // Return updated course data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($course);
    exit;
}

// Handle DELETE request
if (isset($_POST['id'])) {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete course
    $stmt = $pdo->prepare('
        DELETE FROM دروس
        WHERE id = :id
    ');
    $stmt->execute(['id' => $_POST['id']]);

    // Return success message
    http_response_code(200);
    echo json_encode(array('message' => 'Course deleted successfully'));
    exit;
}

// Handle CREATE request
$stmt = $pdo->prepare('
    INSERT INTO دروس (name, description, user_id)
    VALUES (:name, :description, :user_id)
');
$stmt->execute(['name' => $name, 'description' => $description, 'user_id' => $_SESSION['user_id']]);

// Return created course data
http_response_code(201);
header('Content-Type: application/json');
echo json_encode($pdo->lastInsertId());
exit;

?>
<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM معلمين');
    $stmt->execute();
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($teachers);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request body'));
        exit;
    }

    // Validate input
    $requiredFields = array('اسم', 'عنوان', 'تليفون', 'بريد');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Sanitize input
    $input['اسم'] = htmlspecialchars($input['اسم']);
    $input['عنوان'] = htmlspecialchars($input['عنوان']);
    $input['تليفون'] = htmlspecialchars($input['تليفون']);
    $input['بريد'] = htmlspecialchars($input['بريد']);

    // Insert new teacher
    $stmt = $pdo->prepare('INSERT INTO معلمين (اسم, عنوان, تليفون, بريد) VALUES (:اسم, :عنوان, :تليفون, :بريد)');
    $stmt->bindParam(':اسم', $input['اسم']);
    $stmt->bindParam(':عنوان', $input['عنوان']);
    $stmt->bindParam(':تليفون', $input['تليفون']);
    $stmt->bindParam(':بريد', $input['بريد']);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Teacher added successfully'));
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request body'));
        exit;
    }

    // Validate input
    $requiredFields = array('id', 'اسم', 'عنوان', 'تليفون', 'بريد');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Sanitize input
    $input['اسم'] = htmlspecialchars($input['اسم']);
    $input['عنوان'] = htmlspecialchars($input['عنوان']);
    $input['تليفون'] = htmlspecialchars($input['تليفون']);
    $input['بريد'] = htmlspecialchars($input['بريد']);

    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update existing teacher
    $stmt = $pdo->prepare('UPDATE معلمين SET اسم = :اسم, عنوان = :عنوان, تليفون = :تليفون, بريد = :بريد WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':اسم', $input['اسم']);
    $stmt->bindParam(':عنوان', $input['عنوان']);
    $stmt->bindParam(':تليفون', $input['تليفون']);
    $stmt->bindParam(':بريد', $input['بريد']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Teacher updated successfully'));
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request body'));
        exit;
    }

    // Validate input
    if (!isset($input['id']) || empty($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing required field: id'));
        exit;
    }

    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete existing teacher
    $stmt = $pdo->prepare('DELETE FROM معلمين WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Teacher deleted successfully'));
}
<?php

session_start();
header('Content-Type: application/json');

require_once(__DIR__ . '/../Models/Database.php');
require_once(__DIR__ . '/../Models/SightingsDataSet.php');

// Authentication check

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'error' => 'Authentication required'
    ]);
    exit;
}

// POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
    exit;
}
// CSRF token validation
$submittedToken = $_POST['csrf_token'] ?? '';
if (empty($submittedToken) || $submittedToken !== $_SESSION['csrf_token']) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid security token. Please refresh the page.'
    ]);
    exit;
}

try {
    // Validate and sanitize inputs
    $petId = filter_input(INPUT_POST, 'pet_id', FILTER_VALIDATE_INT);
    $comment = trim(htmlspecialchars($_POST['comment'] ?? '', ENT_QUOTES, 'UTF-8'));
    $latitude = filter_input(INPUT_POST, 'latitude', FILTER_VALIDATE_FLOAT);
    $longitude = filter_input(INPUT_POST, 'longitude', FILTER_VALIDATE_FLOAT);

    // Validation
    if (!$petId || empty($comment)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Pet ID and comment are required'
        ]);
        exit;
    }

    if (strlen($comment) < 10) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Comment must be at least 10 characters'
        ]);
        exit;
    }

    // Optional: Validate Portsmouth coordinates
    if ($latitude !== null && $longitude !== null) {
        if ($latitude < 50.75 || $latitude > 50.85 || $longitude < -1.15 || $longitude > -1.05) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Coordinates must be in Portsmouth area'
            ]);
            exit;
        }
    }

    // Add sighting to database
    $sightingsDataSet = new SightingsDataSet();
    $sightingId = $sightingsDataSet->addSighting(
        $petId,
        1,
        $comment,
        $latitude,
        $longitude
    );

    echo json_encode([
        'success' => true,
        'message' => 'Sighting reported successfully',
        'sighting_id' => $sightingId
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to add sighting',
        'message' => $e->getMessage() // Remove in production
    ]);
}
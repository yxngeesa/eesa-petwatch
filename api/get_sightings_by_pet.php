<?php

session_start();
header('Content-Type: application/json');

require_once('../Models/Database.php');

try {
    $petId = filter_input(INPUT_GET, 'pet_id', FILTER_VALIDATE_INT);

    if (!$petId) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Valid pet ID required'
        ]);
        exit;
    }

    $dbInstance = Database::getInstance();
    $dbHandle = $dbInstance->getdbConnection();

    $sqlQuery = "SELECT 
                    s.id,
                    s.pet_id,
                    s.comment,
                    s.latitude,
                    s.longitude,
                    s.timestamp,
                    u.username
                FROM sightings s
                JOIN users u ON s.user_id = u.id
                WHERE s.pet_id = :pet_id
                ORDER BY s.timestamp DESC";

    $statement = $dbHandle->prepare($sqlQuery);
    $statement->execute(['pet_id' => $petId]);

    $sightings = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $sightings,
        'count' => count($sightings)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred',
        'message' => $e->getMessage() // Remove in production
    ]);
}
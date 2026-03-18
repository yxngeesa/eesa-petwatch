<?php

session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once('../Models/Database.php');

try {
    $dbInstance = Database::getInstance();
    $dbHandle = $dbInstance->getdbConnection();

    // Get pets with their most recent sighting location
    $sqlQuery = "SELECT DISTINCT 
                    p.id as pet_id,
                    p.name,
                    p.species,
                    p.breed,
                    p.color,
                    p.description,
                    p.status,
                    p.photo_url,
                    s.latitude,
                    s.longitude,
                    s.timestamp,
                    COUNT(DISTINCT s.id) as sighting_count
                FROM pets p
                LEFT JOIN sightings s ON p.id = s.pet_id
                WHERE (p.status = 'lost' OR p.status = 'found')
                GROUP BY p.id
                HAVING s.latitude IS NOT NULL AND s.longitude IS NOT NULL
                ORDER BY s.timestamp DESC";

    $statement = $dbHandle->prepare($sqlQuery);
    $statement->execute();

    $pets = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $pets,
        'count' => count($pets)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred',
        'message' => $e->getMessage() // Remove in production
    ]);
}
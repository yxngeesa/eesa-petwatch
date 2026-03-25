<?php

session_start();
header('Content-Type: application/json');

require_once(__DIR__ . '/../Models/Database.php');

try {
    $dbInstance = Database::getInstance();
    $dbHandle = $dbInstance->getdbConnection();

    $sqlQuery = "
        SELECT
            p.id AS pet_id,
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
            counts.sighting_count
        FROM pets p
        INNER JOIN (
            SELECT pet_id, MAX(timestamp) AS latest_timestamp
            FROM sightings
            WHERE latitude IS NOT NULL AND longitude IS NOT NULL
            GROUP BY pet_id
        ) latest
            ON latest.pet_id = p.id
        INNER JOIN sightings s
            ON s.pet_id = latest.pet_id
           AND s.timestamp = latest.latest_timestamp
        INNER JOIN (
            SELECT pet_id, COUNT(*) AS sighting_count
            FROM sightings
            GROUP BY pet_id
        ) counts
            ON counts.pet_id = p.id
        WHERE p.status = 'lost'
        ORDER BY s.timestamp DESC
    ";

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
        'error' => 'Database error occurred'
    ]);
}
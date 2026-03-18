<?php

session_start();
header('Content-Type: application/json');

require_once(__DIR__ . '/../Models/Database.php');

try {
    $dbInstance = Database::getInstance();
    $dbHandle = $dbInstance->getdbConnection();

    // Get search parameters
    $keyword = trim($_GET['keyword'] ?? '');
    $species = trim($_GET['species'] ?? '');
    $status = trim($_GET['status'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = 20; // Results per page
    $offset = ($page - 1) * $limit;

    // Build dynamic query
    $conditions = [];
    $params = [];

    if (!empty($keyword)) {
        $conditions[] = "(p.name LIKE :keyword OR p.breed LIKE :keyword2 OR p.description LIKE :keyword3)";
        $params['keyword'] = '%' . $keyword . '%';
        $params['keyword2'] = '%' . $keyword . '%';
        $params['keyword3'] = '%' . $keyword . '%';
    }

    if (!empty($species)) {
        $conditions[] = "p.species = :species";
        $params['species'] = $species;
    }

    if (!empty($status)) {
        $conditions[] = "p.status = :status";
        $params['status'] = $status;
    }

    $whereClause = '';
    if (!empty($conditions)) {
        $whereClause = 'WHERE ' . implode(' AND ', $conditions);
    }

    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total FROM pets p $whereClause";
    $countStmt = $dbHandle->prepare($countQuery);
    $countStmt->execute($params);
    $totalResults = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get paginated results
    $sqlQuery = "SELECT 
                    p.id,
                    p.name,
                    p.species,
                    p.breed,
                    p.color,
                    p.description,
                    p.status,
                    p.photo_url,
                    p.date_reported,
                    (SELECT COUNT(*) FROM sightings s WHERE s.pet_id = p.id) as sighting_count
                FROM pets p
                $whereClause
                ORDER BY p.name ASC
                LIMIT :limit OFFSET :offset";

    $statement = $dbHandle->prepare($sqlQuery);

    // Bind all search params
    foreach ($params as $key => $value) {
        $statement->bindValue(':' . $key, $value);
    }
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);

    $statement->execute();
    $pets = $statement->fetchAll(PDO::FETCH_ASSOC);

    // Get available species for filter dropdown
    $speciesQuery = "SELECT DISTINCT species FROM pets ORDER BY species";
    $speciesStmt = $dbHandle->prepare($speciesQuery);
    $speciesStmt->execute();
    $availableSpecies = $speciesStmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode([
        'success' => true,
        'data' => $pets,
        'total' => (int)$totalResults,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($totalResults / $limit),
        'species_list' => $availableSpecies
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Search failed',
        'message' => $e->getMessage()
    ]);
}
<?php
require_once(__DIR__ . '/Database.php');
require_once(__DIR__ . '/SightingData.php');

class SightingsDataSet {
    protected $_dbHandle;
    protected $_dbInstance;

    public function __construct() {
        $this->_dbInstance = Database::getInstance();
        $this->_dbHandle = $this->_dbInstance->getdbConnection();
    }

    /**
     * Add a new sighting to the database
     */
    public function addSighting($petId, $userId, $comment, $latitude = null, $longitude = null) {

        if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'sledge-revives.poseidon.salford.ac.uk') {
            $timestampFunction = "NOW()";
        } else {
            $timestampFunction = "datetime('now')";
        }

        $sqlQuery = "INSERT INTO sightings (pet_id, user_id, comment, latitude, longitude, timestamp) 
                     VALUES (:pet_id, :user_id, :comment, :latitude, :longitude, $timestampFunction)";

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute([
            'pet_id' => $petId,
            'user_id' => $userId,
            'comment' => $comment,
            'latitude' => $latitude,
            'longitude' => $longitude
        ]);

        return $this->_dbHandle->lastInsertId();
    }

    /**
     * Fetch all sightings, ordered by most recent first
     */
    public function fetchAllSightings() {
        $sqlQuery = "SELECT s.*, p.name as pet_name, p.species as pet_species, u.username 
                     FROM sightings s 
                     JOIN pets p ON s.pet_id = p.id 
                     JOIN users u ON s.user_id = u.id 
                     ORDER BY s.timestamp DESC";

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute();

        $sightings = [];
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $sightings[] = $row;
        }

        return $sightings;
    }

    /**
     * Fetch sightings for a specific pet
     */
    public function fetchSightingsByPet($petId) {
        $sqlQuery = "SELECT s.*, u.username 
                     FROM sightings s 
                     JOIN users u ON s.user_id = u.id 
                     WHERE s.pet_id = :pet_id 
                     ORDER BY s.timestamp DESC";

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute(['pet_id' => $petId]);

        $sightings = [];
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $sightings[] = $row;
        }

        return $sightings;
    }
}
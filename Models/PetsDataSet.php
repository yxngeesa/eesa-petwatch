<?php


require_once('Database.php');
require_once('PetData.php');

/**
 * Class PetsDataSet
 * Manages all database queries related to the 'pets' table.
 */
class PetsDataSet
{
    protected $_dbHandle, $_dbInstance;


    public function __construct()
    {
        $this->_dbInstance = Database::getInstance();
        $this->_dbHandle = $this->_dbInstance->getdbConnection();
    }

    public function fetchAllPets()
    {
        // select all records from the pets table
        $sqlQuery = 'SELECT * FROM pets';

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute();

        $dataSet = [];

        while ($row = $statement->fetch()) {
            $dataSet[] = new PetData($row);
        }
        return $dataSet;
    }

    /**
     * Fetches all pets belonging to a specific owner.
     * @param int $ownerId The ID of the owner.
     * @return PetData[] An array of PetData objects.
     */
    public function fetchByOwnerId($ownerId)
    {
        $sqlQuery = 'SELECT * FROM pets WHERE user_id = :ownerId';

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':ownerId', $ownerId);

        $statement->execute();

        $dataSet = [];
        while ($row = $statement->fetch()) {
            $dataSet[] = new PetData($row);
        }
        return $dataSet;
    }

    /**
     * Adds a new pet to the database.
     * @param string $name
     * @param string $species
     * @param string $breed
     * @param string $color
     * @param string $description
     * @param string $status
     * @param int    $userId
     * @param string $dateReported
     */
    public function addPet($name, $species, $breed, $color, $description, $status, $userId, $dateReported) {
        $sqlQuery = 'INSERT INTO pets (name, species, breed, color, description, status, user_id, date_reported) VALUES (:name, :species, :breed, :color, :description, :status, :userId, :dateReported)';

        $statement = $this->_dbHandle->prepare($sqlQuery);

        $statement->bindParam(':name', $name);
        $statement->bindParam(':species', $species);
        $statement->bindParam(':breed', $breed);
        $statement->bindParam(':color', $color);
        $statement->bindParam(':description', $description);
        $statement->bindParam(':status', $status);
        $statement->bindParam(':userId', $userId);
        $statement->bindParam(':dateReported', $dateReported); // Bind the new parameter

        $statement->execute();
    }

    /**
     * Fetches a single pet from the database by its ID.
     * @param int $petId
     * @return PetData|null A PetData object if found,otherwise null.
     */
    public function fetchById($petId) {
        $sqlQuery = 'SELECT * FROM pets WHERE id = :petId';

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':petId', $petId);

        $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new PetData($row);
        }
        return null;
    }
    /**
     * @param int $id The ID of the pet to update.
     * @param string $name
     * @param string $species
     * @param string $breed
     * @param string $color
     * @param string $description
     * @param string $status
     */
    public function updatePet($id, $name, $species, $breed, $color, $description, $status) {
        $sqlQuery = 'UPDATE pets SET name = :name, species = :species, breed = :breed, color = :color, description = :description, status = :status WHERE id = :id';

        $statement = $this->_dbHandle->prepare($sqlQuery);

        $statement->bindParam(':id', $id);
        $statement->bindParam(':name', $name);
        $statement->bindParam(':species', $species);
        $statement->bindParam(':breed', $breed);
        $statement->bindParam(':color', $color);
        $statement->bindParam(':description', $description);
        $statement->bindParam(':status', $status);

        $statement->execute();
    }
    /**
     * @param int $id The ID of the pet to delete.
     */
    public function deletePet($id) {
        $sqlQuery = 'DELETE FROM pets WHERE id = :id';

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':id', $id);

        $statement->execute();
    }
    /**
     * Searches for pets based on multiple, combined parameters (Species, Status, Keyword).
     * This enhances the search to meet the '3 parameters combined' requirement.
     * @param string $species The species to filter by.
     * @param string $status The status ('lost' or 'found') to filter by.
     * @param string $keyword The free-text search term (searches name, breed, description).
     * @return PetData[] An array of matching PetData objects.
     */
    public function searchPetsCombined($species, $status, $keyword)
    {
        $sqlQuery = 'SELECT * FROM pets WHERE 1=1';
        $params = [];

        // 1. Filter by Species
        if (!empty($species) && $species !== 'all') {
            $sqlQuery .= ' AND species = :species';
            $params[':species'] = $species;
        }

        // 2. Filter by Status
        if (!empty($status) && $status !== 'all') {
            $sqlQuery .= ' AND status = :status';
            $params[':status'] = $status;
        }

        // 3. Filter by Keyword (Name, Breed, or Description)
        if (!empty($keyword)) {
            $searchKeyword = '%' . $keyword . '%';
            $sqlQuery .= ' AND (name LIKE :keyword OR breed LIKE :keyword OR description LIKE :keyword)';
            $params[':keyword'] = $searchKeyword;
        }

        // This is important for fetching PetData objects
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute($params);

        $dataSet = [];
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $dataSet[] = new PetData($row);
        }
        return $dataSet;
    }

    /**
     * Searches for pets based on a keyword.
     * The search is done based on name,species,breed,color, and description fields.
     * @param string $query The search term.
     * @return PetData[] An array of PetData objects that match the search.
     */
    public function searchPets($query)
    {
        $searchQuery = '%' . $query . '%';

        $sqlQuery = 'SELECT * FROM pets WHERE name LIKE :query OR species LIKE :query OR breed LIKE :query OR color LIKE :query OR description LIKE :query';

        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->bindParam(':query', $searchQuery);

        $statement->execute();

        $dataSet = [];
        while ($row = $statement->fetch()) {
            $dataSet[] = new PetData($row);
        }
        return $dataSet;
    }
}
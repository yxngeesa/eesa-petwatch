<?php
/**
 * Class PetData
 * Represents a single row from the 'pets' database table.
 * (Based on Workshop 8 and StudentData.php sample)
 */
class PetData {
    // Add photo_url property
    protected $_id, $_name, $_species, $_breed, $_color, $_description, $_status, $_user_id, $_date_reported, $_photo_url;

    /**
     * @param array $dbRow A row from the 'pets' database table
     */
    public function __construct($dbRow) {
        $this->_id = $dbRow['id'];
        $this->_name = $dbRow['name'];
        $this->_species = $dbRow['species'];
        $this->_breed = $dbRow['breed'];
        $this->_color = $dbRow['color'];
        $this->_description = $dbRow['description'];
        $this->_status = $dbRow['status'];
        $this->_user_id = $dbRow['user_id'];
        $this->_date_reported = $dbRow['date_reported'];
        // Handle photo_url (check if it exists in the row, provide a fallback)
        $this->_photo_url = isset($dbRow['photo_url']) ? $dbRow['photo_url'] : 'https://placehold.co/600x400/EEE/333?text=No+Image';
    }

    // --- Getter Methods ---
    public function getId() { return $this->_id; }
    public function getName() { return $this->_name; }
    public function getSpecies() { return $this->_species; }
    public function getDescription() { return $this->_description; }
    public function getStatus() { return $this->_status; }
    public function getUserId() { return $this->_user_id; }
    public function getBreed() { return $this->_breed; }
    public function getColor() { return $this->_color; }
    public function getDateReported() { return $this->_date_reported; }

    /**
     * Accessor method (getter) for the pet's photo URL.
     * @return string The pet's photo URL
     */
    public function getPhotoUrl() {
        return $this->_photo_url;
    }
}
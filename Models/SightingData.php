<?php


/**
 * Class SightingData
 * Represents a single row from the 'sightings' database table.
 */
class SightingData
{
    protected $_id, $_pet_id, $_user_id, $_comment, $_latitude, $_longitude, $_timestamp;

    /**
     * Constructor takes a database row and populates the object's properties.
     * @param array $dbRow A row from the 'sightings' database table
     */
    public function __construct($dbRow)
    {
        $this->_id = $dbRow['id'];
        $this->_pet_id = $dbRow['pet_id'];
        $this->_user_id = $dbRow['user_id'];
        $this->_comment = $dbRow['comment'];
        $this->_latitude = $dbRow['latitude'];
        $this->_longitude = $dbRow['longitude'];
        $this->_timestamp = $dbRow['timestamp'];
    }

    public function getId()
    {
        return $this->_id;
    }

    public function getPetId()
    {
        return $this->_pet_id;
    }

    public function getUserId()
    {
        return $this->_user_id;
    }

    public function getComment()
    {
        return $this->_comment;
    }

    public function getLatitude()
    {
        return $this->_latitude;
    }

    public function getLongitude()
    {
        return $this->_longitude;
    }

    public function getTimestamp()
    {
        return $this->_timestamp;
    }
}
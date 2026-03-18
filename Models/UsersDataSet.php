<?php
require_once('Models/Database.php');
require_once('Models/UserData.php');

class UsersDataSet {
    protected $_dbHandle;
    protected $_dbInstance;

    public function __construct() {
        $this->_dbInstance = Database::getInstance();
        $this->_dbHandle = $this->_dbInstance->getdbConnection();
    }

    /**
     * Fetch a user by username
     */
    public function fetchByUsername($username) {
        $sqlQuery = "SELECT * FROM users WHERE username = :username";
        $statement = $this->_dbHandle->prepare($sqlQuery);
        $statement->execute(['username' => $username]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Pass the entire row to UserData constructor
            $user = new UserData($row);
            return $user;
        }

        return null;
    }
}
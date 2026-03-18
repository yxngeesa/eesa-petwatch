<?php

/**
 * Class UserData
 * Represents a single row from the 'users' database table.
 * This class models a user's data, using protected properties for encapsulation.
 */
class UserData {
    // Protected properties to store user data, matching the database columns
    protected $_id, $_username, $_email, $_password_hash, $_role;

    /**
     * The constructor takes a database row (as an associative array)
     * and populates the object's properties.
     * @param array $dbRow A row from the 'users' database table
     */
    public function __construct($dbRow) {
        $this->_id = $dbRow['id'];
        $this->_username = $dbRow['username'];
        $this->_email = $dbRow['email'];
        $this->_password_hash = $dbRow['password_hash'];
        $this->_role = $dbRow['role'];
    }

    /**
     * Accessor method (getter) for the user ID.
     * @return mixed The user's ID
     */
    public function getId() {
        return $this->_id;
    }

    /**
     * Accessor method (getter) for the username.
     * @return string The user's username
     */
    public function getUsername() {
        return $this->_username;
    }

    /**
     * Accessor method (getter) for the email.
     * @return string The user's email address
     */
    public function getEmail() {
        return $this->_email;
    }

    /**
     * Accessor method (getter) for the hashed password.
     * @return string The user's hashed password
     */
    public function getPasswordHash() {
        return $this->_password_hash;
    }

    /**
     * Accessor method (getter) for the user role.
     * @return string The user's role (e.g., 'user' or 'admin')
     */
    public function getRole() {
        return $this->_role;
    }
}
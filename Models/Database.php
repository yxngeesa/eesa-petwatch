<?php

class Database
{
    /**
     * @var Database The single instance of the database
     */
    protected static $_dbInstance = null;

    /**
     * @var PDO The PDO database handle
     */
    protected $_dbHandle;

    /**
     * This is the static method that controls access to the single
     * instance
     *
     * @return Database The single instance of the database
     */
    public static function getInstance()
    {
        if (self::$_dbInstance === null) { // If no instance exists, create one
            self::$_dbInstance = new self();
        }
        return self::$_dbInstance;
    }

    /**
     * The constructor is private to prevent creating a new instance with the 'new' operator.
     */
    private function __construct()
    {
        try {
            // Create a new PDO connection to the SQLite database file in the project root
            $this->_dbHandle = new PDO('sqlite:' . __DIR__ . '/../petwatch.sqlite');
            $this->_dbHandle->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) { // Catch any connection errors
            echo $e->getMessage();
        }
    }

    /**
     * Gets the PDO database connection handle.
     * @return PDO The PDO database handle
     */
    public function getdbConnection()
    {
        return $this->_dbHandle;
    }

}
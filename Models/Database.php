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
        if (self::$_dbInstance === null) {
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
            if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'sledge-revives.poseidon.salford.ac.uk') {
                $this->_dbHandle = new PDO(
                    "mysql:host=localhost;dbname=chc200;charset=utf8mb4",
                    "chc200",
                    "CMEFSJ289RiTb2n"
                );
            } else {
                $this->_dbHandle = new PDO('sqlite:' . __DIR__ . '/../petwatch.sqlite');
            }

            $this->_dbHandle->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Database error: ' . $e->getMessage());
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
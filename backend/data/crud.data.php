<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

require_once "../config/config.php";
require_once __DIR__."/schema.php";


/**
 * CRUD Operations class
 * 
 * This class provides methods to perform basic CRUD operations on a MongoDB database.
 * It includes methods to create, read, update, and delete records.
 * 
 * @package Crud
 * @version 1.0
 * author Your Name
 * @license MIT
 * @link    
 * @since   1.0
 * @todo    Add more methods for advanced operations
 */
class Crud extends DBConfig {
    private static $db;
    private $schemas;

    /**
     * Class Constructor
     * 
     * @param object $db Database connection object
     */
    public function __construct()
    {
        self::$db = self::connect();
        $this->schemas = new Schema(self::$db);
        $this->createSchemas();
    }

    /**
     * Create schemas
     * 
     * @return void
     */
    private function createSchemas() {
        $this->schemas->createUsersTable();
        $this->schemas->createCarsTable();
        $this->schemas->createTestimonialsTable();
        $this->schemas->createLikesTable();
        $this->schemas->createSessionsTable();
    }

    /**
     * Create a new record in a collection
     * 
     * @param string $collection Collection name
     * @param array $data Data to insert
     * @return mixed Inserted ID or false on failure
     */
    public function create($collection, $data) {
        try {
            $result = self::$db->{$collection}->insertOne($data);
            return $result->getInsertedId();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Read all records from a collection
     * 
     * @param string $collection Collection name
     * @param array $fields Fields to select
     * @return array Result set
     */
    public function findAll($collection, $fields = []) {
        try {
            $options = [];
            if (!empty($fields) && $fields !== ['*']) {
                $options['projection'] = array_fill_keys($fields, 1);
            }
            $cursor = self::$db->{$collection}->find([], $options);
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Read one record from a collection based on conditions
     * 
     * @param string $collection Collection name
     * @param array $conditions Conditions for the query
     * @param array $fields Fields to select
     * @return array|false
     */
    public function findOne($collection, $conditions = [], $fields = []) {
        try {
            $options = [];
            if (!empty($fields) && $fields !== ['*']) {
                $options['projection'] = array_fill_keys($fields, 1);
            }
            $result = self::$db->{$collection}->findOne($conditions, $options);
            return $result ? (array) $result : false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Find a record by ID
     * 
     * @param string $collection Collection name
     * @param string $id MongoDB ObjectId
     * @param array $fields Fields to select
     * @return array|false
     */
    public function findById($collection, $id, $fields = []) {
        try {
            $options = [];
            if (!empty($fields) && $fields !== ['*']) {
                $options['projection'] = array_fill_keys($fields, 1);
            }
            $result = self::$db->{$collection}->findOne(
                ['_id' => new MongoDB\BSON\ObjectId($id)],
                $options
            );
            return $result ? (array) $result : false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Find a record by email
     * 
     * @param string $collection Collection name
     * @param string $email Email to search
     * @param array $fields Fields to select
     * @return array|false
     */
    public function findByEmail($collection, $email, $fields = []) {
        try {
            $options = [];
            if (!empty($fields) && $fields !== ['*']) {
                $options['projection'] = array_fill_keys($fields, 1);
            }
            $result = self::$db->{$collection}->findOne(['email' => $email], $options);
            return $result ? (array) $result : false;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Update a record
     * 
     * @param string $collection Collection name
     * @param array $conditions Conditions to match
     * @param array $data Data to update
     * @return bool True on success, false on failure
     */
    public function update($collection, $conditions, $data) {
        try {
            $result = self::$db->{$collection}->updateMany($conditions, ['$set' => $data]);
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Delete a record
     * 
     * @param string $collection Collection name
     * @param array $conditions Conditions to match
     * @return bool True on success, false on failure
     */
    public function delete($collection, $conditions) {
        try {
            $result = self::$db->{$collection}->deleteMany($conditions);
            return $result->getDeletedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Check if a record exists
     * 
     * @param string $collection Collection name
     * @param array $conditions Conditions for the check
     * @return bool True if exists, false otherwise
     */
    public function exists($collection, $conditions) {
        try {
            $count = self::$db->{$collection}->countDocuments($conditions);
            return $count > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}

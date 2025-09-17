<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

/**
 * Database Schema class (MongoDB version)
 * 
 * This class provides methods to create and manage MongoDB collections.
 * It includes methods to create collections with JSON schema validation.
 * 
 * @package Schema
 * @version 1.0
 * author Your Name
 * @license MIT
 * @link    
 * @since   1.0
 */
class Schema {
    private $conn;

    /**
     * Class Constructor
     * 
     * @param object $dbConnection MongoDB Database object
     */
    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    /**
     * Create the users collection
     */
    public function createUsersTable() {
        try {
            $this->conn->createCollection("users", [
                'validator' => [
                    '$jsonSchema' => [
                        'bsonType' => 'object',
                        'required' => ['email', 'password'],
                        'properties' => [
                            'email' => ['bsonType' => 'string'],
                            'password' => ['bsonType' => 'string']
                        ]
                    ]
                ]
            ]);
            return true;
        } catch (MongoDB\Driver\Exception\Exception $e) {
            return false;
        }
    }

    /**
     * Create the cars collection
     */
    public function createCarsTable() {
        try {
            $this->conn->createCollection("car", [
                'validator' => [
                    '$jsonSchema' => [
                        'bsonType' => 'object',
                        'required' => ['cars_id', 'cars_name', 'price'],
                        'properties' => [
                            'cars_id' => ['bsonType' => 'objectId'],
                            'cars_name' => ['bsonType' => 'string'],
                            'price' => ['bsonType' => 'int'],
                            'created_at' => ['bsonType' => 'date']
                        ]
                    ]
                ]
            ]);
            return true;
        } catch (MongoDB\Driver\Exception\Exception $e) {
            return false;
        }
    }

    /**
     * Create the testimonials collection
     */
    public function createTestimonialsTable() {
        try {
            $this->conn->createCollection("testimonials", [
                'validator' => [
                    '$jsonSchema' => [
                        'bsonType' => 'object',
                        'required' => ['Testimonials_id', 'cars_id', 'content'],
                        'properties' => [
                            'Testimonials_id' => ['bsonType' => 'objectId'],
                            'cars_id' => ['bsonType' => 'objectId'],
                            'content' => ['bsonType' => 'string'],
                            'created_at' => ['bsonType' => 'date']
                        ]
                    ]
                ]
            ]);
            return true;
        } catch (MongoDB\Driver\Exception\Exception $e) {
            return false;
        }
    }

    /**
     * Create the likes collection
     */
    public function createLikesTable() {
        try {
            $this->conn->createCollection("likes", [
                'validator' => [
                    '$jsonSchema' => [
                        'bsonType' => 'object',
                        'required' => ['post_id', 'cars_id'],
                        'properties' => [
                            'post_id' => ['bsonType' => 'objectId'],
                            'cars_id' => ['bsonType' => 'objectId'],
                            'created_at' => ['bsonType' => 'date']
                        ]
                    ]
                ]
            ]);
            return true;
        } catch (MongoDB\Driver\Exception\Exception $e) {
            return false;
        }
    }

    /**
     * Create the sessions collection
     */
    public function createSessionsTable() {
        try {
            $this->conn->createCollection("sessions", [
                'validator' => [
                    '$jsonSchema' => [
                        'bsonType' => 'object',
                        'required' => ['session_id', 'session_token', 'ip_address', 'user_agent'],
                        'properties' => [
                            'cars_id' => ['bsonType' => 'objectId'],
                            'session_id' => ['bsonType' => 'string'],
                            'session_start_time' => ['bsonType' => 'date'],
                            'session_end_time' => ['bsonType' => ['date', 'null']],
                            'session_token' => ['bsonType' => 'string'],
                            'session_status' => ['enum' => ['active', 'inactive']],
                            'ip_address' => ['bsonType' => 'string'],
                            'user_agent' => ['bsonType' => 'string']
                        ]
                    ]
                ]
            ]);
            return true;
        } catch (MongoDB\Driver\Exception\Exception $e) {
            return false;
        }
    }
}

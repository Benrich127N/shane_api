<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");


require_once __DIR__ . '/../vendor/autoload.php'; // safer path
use MongoDB\Client;

/**
 * Database Configuration Class
 * 
 * This class handles the database connection settings and provides methods to connect to MongoDB.
 * 
 * @package Database
 * @version 1.0
 */
class DBConfig
{
    /**
     * Database settings
     * 
     * @return object Returns an object containing database settings
     */
    protected static function dbSettings() {
        $settings = [
            "db_host" => "localhost",
            "db_port" => "27017",
            "db_name" => "bammuk",
        ];
        return (object) $settings;
    }
     
    /**
     * Connect to the database
     * @return object Returns a MongoDB Database object
     * @throws Exception If the connection fails
     */
    public static function connect() {
        $settings = self::dbSettings();

        try {
            $uri = "mongodb://{$settings->db_host}:{$settings->db_port}";
            $client = new Client($uri);

            // Return a specific database (like PDO did for MySQL)
            return $client->selectDatabase($settings->db_name);
        } catch (Exception $e) {
            return [
                'statuscode' => 500,
                'status' => "Connection failed: " . $e->getMessage(),
                'error' => true
            ];
        }
    }
}

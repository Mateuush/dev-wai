<?php

require_once __DIR__.'/../../vendor/autoload.php';

class Database {
    private static $instance = null;
    private $db;

    private function __construct() {
        $client = new MongoDB\Client(DB_URI, ['username' => DB_USERNAME, 'password' => DB_PASSWORD]);
        $this->db = $client->{DB_NAME};
    }

    public static function get(): MongoDB\Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return (self::$instance)->db;
    }
}
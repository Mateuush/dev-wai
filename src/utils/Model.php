<?php

require_once 'Database.php';

class Model {
    protected $db, $collection;

    public function getDatabaseConnection() {
        $this->db = Database::get();
    }

    protected function setCollection(string $name) {
        $this->collection = $this->db->{$name};
    }
}
<?php

class Database {
    private static $instance = null;
    private $mysqli;

    private function __construct() {
        $this->mysqli = new mysqli(
            '127.0.0.1',
            'root',
            '',
            'mglsi_news'
        );

        if ($this->mysqli->connect_errno) {
            throw new Exception('Erreur de connexion BD: ' . $this->mysqli->connect_error);
        }
        $this->mysqli->set_charset('utf8mb4');
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->mysqli;
    }

    public static function escape($string) {
        $conn = self::getInstance()->getConnection();
        return htmlspecialchars($conn->real_escape_string($string), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
    }
}

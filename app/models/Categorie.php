<?php

class Categorie {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT id, libelle FROM Categorie ORDER BY libelle";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getCount() {
        return (int)$this->db->query('SELECT COUNT(*) AS c FROM Categorie')->fetch_assoc()['c'];
    }

    public function getTop() {
        $sql = "SELECT c.id, c.libelle, COUNT(a.id) AS cnt
                FROM Categorie c
                LEFT JOIN Article a ON c.id = a.categorie
                GROUP BY c.id
                ORDER BY cnt DESC
                LIMIT 1";
        return $this->db->query($sql)->fetch_assoc();
    }
}

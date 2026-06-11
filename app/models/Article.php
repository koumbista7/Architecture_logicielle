<?php

class Article {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                       c.id AS categorie_id, c.libelle AS categorie
                FROM Article a
                LEFT JOIN Categorie c ON a.categorie = c.id
                ORDER BY a.dateCreation DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                                           c.id AS categorie_id, c.libelle AS categorie
                                    FROM Article a
                                    LEFT JOIN Categorie c ON a.categorie = c.id
                                    WHERE a.id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($titre, $contenu, $categorie = null) {
        $categorie_val = $categorie ? (int)$categorie : 0;
        $stmt = $this->db->prepare("INSERT INTO Article (titre, contenu, categorie, dateCreation, dateModification)
                                   VALUES (?, ?, NULLIF(?, 0), NOW(), NOW())");
        $stmt->bind_param('ssi', $titre, $contenu, $categorie_val);
        $success = $stmt->execute();
        return $success ? $this->db->insert_id : false;
    }

    public function update($id, $titre, $contenu, $categorie = null) {
        $categorie_val = $categorie ? (int)$categorie : 0;
        $stmt = $this->db->prepare("UPDATE Article SET titre = ?, contenu = ?, categorie = NULLIF(?, 0), dateModification = NOW()
                                   WHERE id = ?");
        $stmt->bind_param('ssii', $titre, $contenu, $categorie_val, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM Article WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}

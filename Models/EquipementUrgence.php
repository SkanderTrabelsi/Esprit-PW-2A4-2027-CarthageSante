
<?php

require_once __DIR__ . '/../config/database.php';

class EquipementUrgence
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function afficher()
    {
        $sql = "SELECT e.*, a.type_urgence, a.localisation
                FROM equipement_urgence e
                INNER JOIN alerte_urgence a
                ON e.id_alerte = a.id_alerte
                ORDER BY e.id_equipement DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter($data)
    {
        $sql = "INSERT INTO equipement_urgence
                (id_alerte, type_besoin, nom_equipement,
                 groupe_sanguin, quantite, description, statut)
                VALUES
                (:id_alerte, :type_besoin, :nom,
                 :groupe, :quantite, :description, :statut)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id_alerte' => $data['id_alerte'],
            ':type_besoin' => $data['type_besoin'],
            ':nom' => $data['nom_equipement'],
            ':groupe' => $data['groupe_sanguin'] ?: null,
            ':quantite' => $data['quantite'],
            ':description' => $data['description'],
            ':statut' => $data['statut']
        ]);
    }

    public function trouver($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM equipement_urgence
             WHERE id_equipement = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function modifier($id, $data)
    {
        $sql = "UPDATE equipement_urgence SET
                id_alerte = :alerte,
                type_besoin = :type,
                nom_equipement = :nom,
                groupe_sanguin = :groupe,
                quantite = :quantite,
                description = :description,
                statut = :statut
                WHERE id_equipement = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':alerte' => $data['id_alerte'],
            ':type' => $data['type_besoin'],
            ':nom' => $data['nom_equipement'],
            ':groupe' => $data['groupe_sanguin'] ?: null,
            ':quantite' => $data['quantite'],
            ':description' => $data['description'],
            ':statut' => $data['statut'],
            ':id' => $id
        ]);
    }

    public function supprimer($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM equipement_urgence
             WHERE id_equipement = ?"
        );

        return $stmt->execute([$id]);
    }

    public function afficherAlertes()
    {
        $sql = "SELECT id_alerte, type_urgence, localisation
                FROM alerte_urgence
                ORDER BY date_alerte DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}

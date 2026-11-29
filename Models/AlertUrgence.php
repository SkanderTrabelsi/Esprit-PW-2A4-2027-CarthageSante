
<?php

require_once __DIR__ . '/../config/database.php';

class AlerteUrgence
{
    private $conn;
    private $table = "alerte_urgence";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function afficher()
    {
        $sql = "SELECT * FROM " . $this->table .
               " ORDER BY date_alerte DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter($data)
    {
        $sql = "INSERT INTO alerte_urgence
        (id_utilisateur, type_urgence, description, localisation,
         niveau_priorite, statut)
        VALUES (:id_utilisateur, :type_urgence, :description,
                :localisation, :priorite, :statut)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id_utilisateur' => $data['id_utilisateur'],
            ':type_urgence' => $data['type_urgence'],
            ':description' => $data['description'],
            ':localisation' => $data['localisation'],
            ':priorite' => $data['niveau_priorite'],
            ':statut' => $data['statut']
        ]);
    }

    public function trouver($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM alerte_urgence WHERE id_alerte = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function modifier($id, $data)
    {
        $sql = "UPDATE alerte_urgence SET
                type_urgence = :type_urgence,
                description = :description,
                localisation = :localisation,
                niveau_priorite = :priorite,
                statut = :statut
                WHERE id_alerte = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':type_urgence' => $data['type_urgence'],
            ':description' => $data['description'],
            ':localisation' => $data['localisation'],
            ':priorite' => $data['niveau_priorite'],
            ':statut' => $data['statut'],
            ':id' => $id
        ]);
    }

    public function supprimer($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM alerte_urgence WHERE id_alerte = ?"
        );

        return $stmt->execute([$id]);
    }
}

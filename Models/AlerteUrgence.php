
<?php

require_once __DIR__ . '/../config/database.php';

class AlertUrgence
{
    private $connexion;

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->getConnection();
    }

    // Afficher toutes les alertes
    public function getAll()
    {
        $sql = "SELECT * FROM alerte_urgence
                ORDER BY date_alerte DESC";

        $req = $this->connexion->prepare($sql);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Afficher une alerte
    public function getById($id)
    {
        $sql = "SELECT * FROM alerte_urgence
                WHERE id_alerte = :id";

        $req = $this->connexion->prepare($sql);
        $req->execute(['id' => $id]);

        return $req->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter une alerte
    public function ajouter($data)
    {
        $sql = "INSERT INTO alerte_urgence
                (id_utilisateur, type_urgence, description,
                 localisation, date_alerte, niveau_priorite, statut)
                VALUES
                (:utilisateur, :type, :description,
                 :localisation, NOW(), :priorite, :statut)";

        $req = $this->connexion->prepare($sql);

        return $req->execute([
            'utilisateur' => $data['id_utilisateur'],
            'type' => $data['type_urgence'],
            'description' => $data['description'],
            'localisation' => $data['localisation'],
            'priorite' => $data['niveau_priorite'],
            'statut' => $data['statut']
        ]);
    }

    // Modifier une alerte
    public function modifier($id, $data)
    {
        $sql = "UPDATE alerte_urgence SET
                type_urgence = :type,
                description = :description,
                localisation = :localisation,
                niveau_priorite = :priorite,
                statut = :statut
                WHERE id_alerte = :id";

        $req = $this->connexion->prepare($sql);

        return $req->execute([
            'type' => $data['type_urgence'],
            'description' => $data['description'],
            'localisation' => $data['localisation'],
            'priorite' => $data['niveau_priorite'],
            'statut' => $data['statut'],
            'id' => $id
        ]);
    }

    // Supprimer une alerte
    public function supprimer($id)
    {
        $sql = "DELETE FROM alerte_urgence
                WHERE id_alerte = :id";

        $req = $this->connexion->prepare($sql);

        return $req->execute(['id' => $id]);
    }
}

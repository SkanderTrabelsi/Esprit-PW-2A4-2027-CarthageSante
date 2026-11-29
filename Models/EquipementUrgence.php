
<?php

require_once __DIR__ . '/../config/database.php';

class EquipementUrgence
{
    private $connexion;

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->getConnection();
    }

    // Afficher les équipements avec leur alerte
    public function getAll()
    {
        $sql = "SELECT e.*, a.type_urgence
                FROM equipement_urgence e
                INNER JOIN alerte_urgence a
                ON e.id_alerte = a.id_alerte
                ORDER BY e.id_equipement DESC";

        $req = $this->connexion->prepare($sql);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Afficher un équipement
    public function getById($id)
    {
        $sql = "SELECT * FROM equipement_urgence
                WHERE id_equipement = :id";

        $req = $this->connexion->prepare($sql);
        $req->execute(['id' => $id]);

        return $req->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter un équipement
    public function ajouter($data)
    {
        $sql = "INSERT INTO equipement_urgence
                (id_alerte, type_besoin, nom_equipement,
                 groupe_sanguin, quantite, description, statut)
                VALUES
                (:alerte, :besoin, :nom,
                 :groupe, :quantite, :description, :statut)";

        $req = $this->connexion->prepare($sql);

        return $req->execute([
            'alerte' => $data['id_alerte'],
            'besoin' => $data['type_besoin'],
            'nom' => $data['nom_equipement'],
            'groupe' => !empty($data['groupe_sanguin']) ? $data['groupe_sanguin'] : null,
            'quantite' => $data['quantite'],
            'description' => $data['description'],
            'statut' => $data['statut']
        ]);
    }

    // Modifier un équipement
    public function modifier($id, $data)
    {
        $sql = "UPDATE equipement_urgence SET
                id_alerte = :alerte,
                type_besoin = :besoin,
                nom_equipement = :nom,
                groupe_sanguin = :groupe,
                quantite = :quantite,
                description = :description,
                statut = :statut
                WHERE id_equipement = :id";

        $req = $this->connexion->prepare($sql);

        return $req->execute([
            'alerte' => $data['id_alerte'],
            'besoin' => $data['type_besoin'],
            'nom' => $data['nom_equipement'],
            'groupe' => !empty($data['groupe_sanguin']) ? $data['groupe_sanguin'] : null,
            'quantite' => $data['quantite'],
            'description' => $data['description'],
            'statut' => $data['statut'],
            'id' => $id
        ]);
    }

    // Supprimer un équipement
    public function supprimer($id)
    {
        $sql = "DELETE FROM equipement_urgence
                WHERE id_equipement = :id";

        $req = $this->connexion->prepare($sql);

        return $req->execute(['id' => $id]);
    }

    // Liste des alertes pour le formulaire
    public function getAlertes()
    {
        $sql = "SELECT id_alerte, type_urgence
                FROM alerte_urgence
                ORDER BY id_alerte DESC";

        $req = $this->connexion->prepare($sql);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}

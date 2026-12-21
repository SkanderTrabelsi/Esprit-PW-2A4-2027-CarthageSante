<?php

require_once __DIR__ . '/../../db.php';

class maladieC {

    // Afficher toutes les maladies
    public function listeMaladie() {
        $db = config::getConnexion();

        try {
            $liste = $db->query("SELECT * FROM maladie");
            return $liste;

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }

    // Ajouter une maladie
    public function addMaladie($m) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                INSERT INTO maladie (
                    id_dossier,
                    nom_maladie,
                    description,
                    date_diagnostic,
                    statut
                )
                VALUES (
                    :idd,
                    :nom,
                    :description,
                    :date,
                    :statut
                )
            ");

            $req->execute([
                ":idd" => $m->id_dossier,
                ":nom" => $m->nom_maladie,
                ":description" => $m->description,
                ":date" => $m->date_diagnostic,
                ":statut" => $m->statut
            ]);

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }

    
   // Supprimer une maladie
public function removeMaladie($id, $idDossier) {
    $db = config::getConnexion();

    try {
        $req = $db->prepare("
            DELETE FROM maladie
            WHERE id_maladie = :id
            AND id_dossier = :idd
        ");

        $req->execute([
            ":id" => $id,
            ":idd" => $idDossier
        ]);

    } catch (Exception $e) {
        die("Erreur: " . $e->getMessage());
    }
}

// Modifier une maladie
public function updateMaladie($id, $idDossier, $m) {
    $db = config::getConnexion();

    try {
        $req = $db->prepare("
            UPDATE maladie SET
                nom_maladie = :nom,
                description = :description,
                date_diagnostic = :date,
                statut = :statut
            WHERE id_maladie = :id
            AND id_dossier = :idd
        ");

        $req->execute([
            ":nom" => $m->nom_maladie,
            ":description" => $m->description,
            ":date" => $m->date_diagnostic,
            ":statut" => $m->statut,
            ":id" => $id,
            ":idd" => $idDossier
        ]);

    } catch (Exception $e) {
        die("Erreur: " . $e->getMessage());
    }
}
    // Afficher une maladie selon le dossier
    public function affMaladie($id) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                SELECT * FROM maladie
                WHERE id_dossier = :id
            ");

            $req->execute([
                ":id" => $id
            ]);

            return $req->fetchAll();

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }
}

?>

<?php

require_once __DIR__ . '/../../db.php';

class dossierC {

    // Afficher tous les dossiers
    public function listeDossier() {
        $db = config::getConnexion();

        try {
            $liste = $db->query("SELECT * FROM dossier");
            return $liste;

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }

    // Ajouter un dossier
    public function addDossier($d) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                INSERT INTO dossier (
                    id_utilisateur,
                    date_creation,
                    antecedent_medicaux,
                    allergies,
                    groupe_sanguin,
                    vaccins,
                    poids,
                    taille,
                    tension_arterielle,
                    glycelie,
                    frequence_cardiaque
                )
                VALUES (
                    :idu,
                    :date,
                    :antecedents,
                    :allergies,
                    :groupe,
                    :vaccins,
                    :poids,
                    :taille,
                    :tension,
                    :glycelie,
                    :frequence
                )
            ");

            $req->execute([
                ":idu" => $d->id_utilisateur,
                ":date" => $d->date_creation,
                ":antecedents" => $d->antecedent_medicaux,
                ":allergies" => $d->allergies,
                ":groupe" => $d->groupe_sanguin,
                ":vaccins" => $d->vaccins,
                ":poids" => $d->poids,
                ":taille" => $d->taille,
                ":tension" => $d->tension_arterielle,
                ":glycelie" => $d->glycelie,
                ":frequence" => $d->frequence_cardiaque
            ]);

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }

    // Supprimer un dossier
    public function removeDossier($id) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                DELETE FROM dossier
                WHERE id_dossier = :id
            ");

            $req->execute([
                ":id" => $id
            ]);

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }

    // Modifier un dossier
    public function updateDossier($id, $d) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                UPDATE dossier SET
                    antecedent_medicaux = :antecedents,
                    allergies = :allergies,
                    groupe_sanguin = :groupe,
                    vaccins = :vaccins,
                    poids = :poids,
                    taille = :taille,
                    tension_arterielle = :tension,
                    glycelie = :glycelie,
                    frequence_cardiaque = :frequence
                WHERE id_dossier = :id
            ");

            $req->execute([
                ":antecedents" => $d->antecedent_medicaux,
                ":allergies" => $d->allergies,
                ":groupe" => $d->groupe_sanguin,
                ":vaccins" => $d->vaccins,
                ":poids" => $d->poids,
                ":taille" => $d->taille,
                ":tension" => $d->tension_arterielle,
                ":glycelie" => $d->glycelie,
                ":frequence" => $d->frequence_cardiaque,
                ":id" => $id
            ]);

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }

    // Afficher un dossier selon l'utilisateur
    public function affDossier($id) {         //tnajem t3aytlhamen barra file dossierC.php
        $db = config::getConnexion();   //connecter bdd

        try {     //abda fil code hedha sinon bara lil catch     * ma3neha les colonnes elkol
            $req = $db->prepare("
                SELECT * FROM dossier     
                WHERE id_utilisateur = :id
            ");

            $req->execute([
                ":id" => $id
            ]);

            return $req->fetch();   //recuperation mta3 esultat fil fetch

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }//die ywa9ef l'execution
    }
}

?>

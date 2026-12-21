<?php
require_once __DIR__ . '/../../db.php';

class rechercheC{
    public function medecins($q){
        $db=config::getConnexion();
        try{
            $motif = '%' . $q . '%';
            $req = $db->prepare("SELECT m.id_medecin, m.specialite, m.adresse_cabinet, m.ville, m.horaires_travail,
                m.teleconsultation_active, u.nom, u.prenom, u.telephone, u.photo_profil_url
                FROM medecins m
                JOIN utilisateurs u ON m.id_utilisateur = u.id_utilisateur
                WHERE u.statut = 'actif'
                AND (CONCAT(u.prenom, ' ', u.nom) LIKE :q1 OR CONCAT(u.nom, ' ', u.prenom) LIKE :q2
                    OR m.specialite LIKE :q3 OR m.ville LIKE :q4)
                ORDER BY u.nom, u.prenom
            ");
            $req->execute([
                ":q1" => $motif,
                ":q2" => $motif,
                ":q3" => $motif,
                ":q4" => $motif
            ]);
            return $req-> fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function campagnes($q){
        $db=config::getConnexion();
        try{
            $motif = '%' . $q . '%';
            $req = $db->prepare("SELECT c.*,
                    (SELECT COUNT(*) FROM inscriptions_don i
                    WHERE i.id_campagne = c.id_campagne AND i.statut <> 'annulee') AS nb_inscrits
                FROM campagnes_don c
                WHERE c.statut IN ('prevue','en_cours') AND c.date_campagne >= CURDATE()
                AND (c.titre LIKE :q1 OR c.ville LIKE :q2 OR c.lieu LIKE :q3 OR c.organisateur LIKE :q4)
                ORDER BY c.date_campagne ASC, c.heure_debut ASC
            ");
            $req->execute([
                ":q1" => $motif,
                ":q2" => $motif,
                ":q3" => $motif,
                ":q4" => $motif
            ]);
            return $req-> fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function pharmacies($q){
        $db=config::getConnexion();
        try{
            $motif = '%' . $q . '%';
            $req = $db->prepare("SELECT pharmacies.*, utilisateurs.telephone, utilisateurs.photo_profil_url
                FROM pharmacies
                INNER JOIN utilisateurs ON pharmacies.id_utilisateur = utilisateurs.id_utilisateur
                WHERE utilisateurs.statut = 'actif'
                AND (pharmacies.nom_officine LIKE :q1 OR pharmacies.ville LIKE :q2 OR pharmacies.adresse LIKE :q3)
                ORDER BY pharmacies.nom_officine
            ");
            $req->execute([
                ":q1" => $motif,
                ":q2" => $motif,
                ":q3" => $motif
            ]);
            return $req-> fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function medicaments($q){
        $db=config::getConnexion();
        try{
            $motif = '%' . $q . '%';
            $req = $db->prepare("SELECT m.id_medicament, m.nom, c.nom AS categorie,
                    MIN(dispo.prix) AS prix_min,
                    COUNT(DISTINCT dispo.id_pharmacie) AS nb_pharmacies,
                    SUBSTRING_INDEX(GROUP_CONCAT(dispo.image ORDER BY dispo.prix SEPARATOR '|'), '|', 1) AS image
                FROM medicaments m
                INNER JOIN categories_medicament c ON m.id_categorie = c.id_categorie
                LEFT JOIN (
                    SELECT s.id_medicament, s.id_pharmacie, s.prix, s.image
                    FROM stocks s
                    INNER JOIN pharmacies p ON s.id_pharmacie = p.id_pharmacie
                    INNER JOIN utilisateurs u ON p.id_utilisateur = u.id_utilisateur
                    WHERE s.quantite > 0 AND u.statut = 'actif'
                ) dispo ON dispo.id_medicament = m.id_medicament
                WHERE m.nom LIKE :q
                GROUP BY m.id_medicament, m.nom, c.nom
                ORDER BY nb_pharmacies DESC, m.nom
            ");
            $req->execute([
                ":q" => $motif
            ]);
            return $req-> fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }   
    }
}
?>
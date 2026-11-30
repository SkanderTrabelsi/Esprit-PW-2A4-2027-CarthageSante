<?php
/**
 * MODEL — URGENCES
 * Toutes les requêtes SQL liées aux alertes d'urgence.
 */
require_once __DIR__ . '/../db.php';

class UrgenceModel {
    private function db(): PDO { return config::getConnexion(); }

    public function mesAlertes(int $userId): array {
        $q = $this->db()->prepare("SELECT * FROM alertes_urgence WHERE id_utilisateur=:u ORDER BY date_creation DESC");
        $q->execute([':u'=>$userId]);
        return $q->fetchAll();
    }

    public function toutesAlertes(): array {
        return $this->db()->query("SELECT a.*, u.nom, u.prenom FROM alertes_urgence a JOIN utilisateurs u ON u.id_utilisateur=a.id_utilisateur ORDER BY FIELD(a.niveau_priorite,'critique','elevee','moyenne','faible'), a.date_creation DESC")->fetchAll();
    }

    public function creerAlerte(int $userId, array $d): int {
        $db = $this->db();
        $db->beginTransaction();
        try {
            $q = $db->prepare("INSERT INTO alertes_urgence (id_utilisateur,titre,type_urgence,description,localisation,niveau_priorite) VALUES (:u,:t,:ty,:d,:l,:p)");
            $q->execute([':u'=>$userId, ':t'=>$d['titre'], ':ty'=>$d['type_urgence'], ':d'=>$d['description'], ':l'=>$d['localisation'], ':p'=>$d['niveau_priorite']]);
            $id = (int)$db->lastInsertId();

            if (!empty($d['nom_equipement'])) {
                $e = $db->prepare("INSERT INTO equipements_urgence (id_alerte,type_besoin,nom_equipement,groupe_sanguin,quantite,description,statut) VALUES (:a,:t,:n,:g,:q,:d,'recherche')");
                $e->execute([':a'=>$id, ':t'=>$d['type_besoin'], ':n'=>$d['nom_equipement'], ':g'=>($d['groupe_sanguin'] ?? '') ?: null, ':q'=>(int)$d['quantite'], ':d'=>($d['description_equipement'] ?? '') ?: null]);
            }
            $db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }

    public function ajouterEquipement(int $userId, array $d): void {
        $q = $this->db()->prepare("INSERT INTO equipements_urgence (id_alerte,type_besoin,nom_equipement,groupe_sanguin,quantite,description,statut) SELECT a.id_alerte,:t,:n,:g,:q,:d,'recherche' FROM alertes_urgence a WHERE a.id_alerte=:a AND a.id_utilisateur=:u");
        $q->execute([':t'=>$d['type_besoin'], ':n'=>$d['nom_equipement'], ':g'=>($d['groupe_sanguin'] ?? '') ?: null, ':q'=>(int)$d['quantite'], ':d'=>($d['description'] ?? '') ?: null, ':a'=>(int)$d['id_alerte'], ':u'=>$userId]);
        if ($q->rowCount() === 0) throw new RuntimeException("Alerte introuvable ou non autorisée.");
    }

    public function tousLesEquipementsUtilisateur(int $userId): array {
        $q = $this->db()->prepare("SELECT e.*, a.titre AS titre_alerte FROM equipements_urgence e JOIN alertes_urgence a ON a.id_alerte=e.id_alerte WHERE a.id_utilisateur=:u ORDER BY e.id_equipement DESC");
        $q->execute([':u'=>$userId]);
        return $q->fetchAll();
    }

    public function tousEquipements(): array {
        return $this->db()->query("SELECT e.*,a.titre AS titre_alerte,u.nom,u.prenom FROM equipements_urgence e JOIN alertes_urgence a ON a.id_alerte=e.id_alerte JOIN utilisateurs u ON u.id_utilisateur=a.id_utilisateur ORDER BY e.id_equipement DESC")->fetchAll();
    }

    public function changerStatutAlerte(int $id, string $statut): void {
        $q = $this->db()->prepare("UPDATE alertes_urgence SET statut=:s WHERE id_alerte=:id");
        $q->execute([':s'=>$statut, ':id'=>$id]);
    }

    public function changerStatutEquipement(int $id, string $statut): void {
        $q = $this->db()->prepare("UPDATE equipements_urgence SET statut=:s WHERE id_equipement=:id");
        $q->execute([':s'=>$statut, ':id'=>$id]);
    }
}

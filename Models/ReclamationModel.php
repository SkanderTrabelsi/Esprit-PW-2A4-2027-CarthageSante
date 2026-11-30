<?php
/**
 * MODEL — RÉCLAMATIONS
 * Toutes les requêtes SQL liées aux réclamations des utilisateurs.
 */
require_once __DIR__ . '/../db.php';

class ReclamationModel {
    private function db(): PDO { return config::getConnexion(); }

    public function mesReclamations(int $userId): array {
        $q = $this->db()->prepare("SELECT r.*, (SELECT COUNT(*) FROM reponses rp WHERE rp.id_reclamation=r.id_reclamation) AS nb_reponses FROM reclamations r WHERE r.id_utilisateur=:u ORDER BY r.date_reclamation DESC");
        $q->execute([':u'=>$userId]);
        return $q->fetchAll();
    }

    public function creer(int $userId, array $d): void {
        $q = $this->db()->prepare("INSERT INTO reclamations (id_utilisateur,sujet,categorie,description) VALUES (:u,:s,:c,:d)");
        $q->execute([':u'=>$userId, ':s'=>$d['sujet'], ':c'=>$d['categorie'], ':d'=>$d['description']]);
    }

    public function toutes(): array {
        return $this->db()->query("SELECT r.*,u.nom,u.prenom,u.email FROM reclamations r JOIN utilisateurs u ON u.id_utilisateur=r.id_utilisateur ORDER BY FIELD(r.statut,'nouvelle','en_cours','resolue','rejetee'),r.date_reclamation DESC")->fetchAll();
    }

    public function changerStatut(int $id, string $statut): void {
        $q = $this->db()->prepare("UPDATE reclamations SET statut=:s WHERE id_reclamation=:id");
        $q->execute([':s'=>$statut, ':id'=>$id]);
    }
}

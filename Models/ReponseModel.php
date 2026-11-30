<?php
/**
 * MODEL — RÉPONSES AUX RÉCLAMATIONS
 * Enregistrement et consultation des réponses envoyées par l'administration.
 */
require_once __DIR__ . '/../db.php';

class ReponseModel {
    private function db(): PDO { return config::getConnexion(); }

    public function pourUtilisateur(int $userId): array {
        $q = $this->db()->prepare("SELECT rp.*,r.sujet FROM reponses rp JOIN reclamations r ON r.id_reclamation=rp.id_reclamation WHERE r.id_utilisateur=:u ORDER BY rp.date_reponse DESC");
        $q->execute([':u'=>$userId]);
        return $q->fetchAll();
    }

    public function pourReclamation(int $id): array {
        $q = $this->db()->prepare("SELECT rp.*,u.nom,u.prenom FROM reponses rp JOIN utilisateurs u ON u.id_utilisateur=rp.id_utilisateur WHERE rp.id_reclamation=:id ORDER BY rp.date_reponse ASC");
        $q->execute([':id'=>$id]);
        return $q->fetchAll();
    }

    public function repondre(int $id, int $adminId, string $message, string $statut): void {
        $db = $this->db();
        $db->beginTransaction();
        try {
            $q = $db->prepare("INSERT INTO reponses (id_reclamation,id_utilisateur,message) SELECT id_reclamation,:u,:m FROM reclamations WHERE id_reclamation=:id");
            $q->execute([':u'=>$adminId, ':m'=>$message, ':id'=>$id]);
            if (!$q->rowCount()) throw new RuntimeException("Réclamation introuvable.");

            $s = $db->prepare("UPDATE reclamations SET statut=:s WHERE id_reclamation=:id");
            $s->execute([':s'=>$statut, ':id'=>$id]);
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }
}

<?php
/**
 * MODEL — ÉQUIPEMENTS D'URGENCE
 * Gestion des besoins en sang, matériel et médicaments.
 */
require_once __DIR__ . '/../db.php';

class EquipementModel {
    private function db(): PDO { return config::getConnexion(); }

    public function ajouter(int $userId, array $d): void {
        $q = $this->db()->prepare("INSERT INTO equipements_urgence (id_alerte,type_besoin,nom_equipement,groupe_sanguin,quantite,description,statut) SELECT a.id_alerte,:t,:n,:g,:q,:d,'recherche' FROM alertes_urgence a WHERE a.id_alerte=:a AND a.id_utilisateur=:u");
        $q->execute([':t'=>$d['type_besoin'], ':n'=>$d['nom_equipement'], ':g'=>($d['groupe_sanguin'] ?? '') ?: null, ':q'=>(int)$d['quantite'], ':d'=>($d['description'] ?? '') ?: null, ':a'=>(int)$d['id_alerte'], ':u'=>$userId]);
        if ($q->rowCount() === 0) throw new RuntimeException("Alerte introuvable ou non autorisée.");
    }

    public function pourUtilisateur(int $userId): array {
        $q = $this->db()->prepare("SELECT e.*, a.titre AS titre_alerte FROM equipements_urgence e JOIN alertes_urgence a ON a.id_alerte=e.id_alerte WHERE a.id_utilisateur=:u ORDER BY e.id_equipement DESC");
        $q->execute([':u'=>$userId]);
        return $q->fetchAll();
    }

    public function tous(): array {
        return $this->db()->query("SELECT e.*,a.titre AS titre_alerte,u.nom,u.prenom FROM equipements_urgence e JOIN alertes_urgence a ON a.id_alerte=e.id_alerte JOIN utilisateurs u ON u.id_utilisateur=a.id_utilisateur ORDER BY e.id_equipement DESC")->fetchAll();
    }

    public function changerStatut(int $id, string $statut): void {
        $q = $this->db()->prepare("UPDATE equipements_urgence SET statut=:s WHERE id_equipement=:id");
        $q->execute([':s'=>$statut, ':id'=>$id]);
    }
}

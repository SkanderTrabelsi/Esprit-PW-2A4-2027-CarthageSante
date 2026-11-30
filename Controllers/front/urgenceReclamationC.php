<?php
require_once __DIR__ . '/../../db.php';

class urgenceCarthage {
    private function db() { return config::getConnexion(); }

    public function mesAlertes(int $userId): array {
        $q=$this->db()->prepare("SELECT * FROM alertes_urgence WHERE id_utilisateur=:u ORDER BY date_creation DESC");
        $q->execute([':u'=>$userId]); return $q->fetchAll();
    }
    public function tousLesEquipementsUtilisateur(int $userId): array {
        $q=$this->db()->prepare("SELECT e.*, a.titre AS titre_alerte FROM equipements_urgence e JOIN alertes_urgence a ON a.id_alerte=e.id_alerte WHERE a.id_utilisateur=:u ORDER BY e.id_equipement DESC");
        $q->execute([':u'=>$userId]); return $q->fetchAll();
    }
    public function creerAlerte(int $userId, array $d): int {
        $db=$this->db(); $db->beginTransaction();
        try {
            $q=$db->prepare("INSERT INTO alertes_urgence (id_utilisateur,titre,type_urgence,description,localisation,niveau_priorite) VALUES (:u,:t,:ty,:d,:l,:p)");
            $q->execute([':u'=>$userId,':t'=>$d['titre'],':ty'=>$d['type_urgence'],':d'=>$d['description'],':l'=>$d['localisation'],':p'=>$d['niveau_priorite']]);
            $id=(int)$db->lastInsertId();
            if (!empty($d['nom_equipement'])) {
                $e=$db->prepare("INSERT INTO equipements_urgence (id_alerte,type_besoin,nom_equipement,groupe_sanguin,quantite,description,statut) VALUES (:a,:t,:n,:g,:q,:d,'recherche')");
                $e->execute([':a'=>$id,':t'=>$d['type_besoin'],':n'=>$d['nom_equipement'],':g'=>$d['groupe_sanguin'] ?: null,':q'=>(int)$d['quantite'],':d'=>$d['description_equipement'] ?: null]);
            }
            $db->commit(); return $id;
        } catch(Throwable $e) { $db->rollBack(); throw $e; }
    }
    public function ajouterEquipement(int $userId, array $d): void {
        $q=$this->db()->prepare("INSERT INTO equipements_urgence (id_alerte,type_besoin,nom_equipement,groupe_sanguin,quantite,description,statut) SELECT a.id_alerte,:t,:n,:g,:q,:d,'recherche' FROM alertes_urgence a WHERE a.id_alerte=:a AND a.id_utilisateur=:u");
        $q->execute([':t'=>$d['type_besoin'],':n'=>$d['nom_equipement'],':g'=>$d['groupe_sanguin'] ?: null,':q'=>(int)$d['quantite'],':d'=>$d['description'] ?: null,':a'=>(int)$d['id_alerte'],':u'=>$userId]);
        if ($q->rowCount()===0) throw new RuntimeException("Alerte introuvable ou non autorisée.");
    }
    public function toutesAlertes(): array {
        return $this->db()->query("SELECT a.*, u.nom, u.prenom FROM alertes_urgence a JOIN utilisateurs u ON u.id_utilisateur=a.id_utilisateur ORDER BY FIELD(a.niveau_priorite,'critique','elevee','moyenne','faible'), a.date_creation DESC")->fetchAll();
    }
    public function changerStatutAlerte(int $id, string $statut): void {
        $q=$this->db()->prepare("UPDATE alertes_urgence SET statut=:s WHERE id_alerte=:id");
        $q->execute([':s'=>$statut,':id'=>$id]);
    }
    public function changerStatutEquipement(int $id, string $statut): void {
        $q=$this->db()->prepare("UPDATE equipements_urgence SET statut=:s WHERE id_equipement=:id");
        $q->execute([':s'=>$statut,':id'=>$id]);
    }
    public function tousEquipements(): array {
        return $this->db()->query("SELECT e.*,a.titre AS titre_alerte,u.nom,u.prenom FROM equipements_urgence e JOIN alertes_urgence a ON a.id_alerte=e.id_alerte JOIN utilisateurs u ON u.id_utilisateur=a.id_utilisateur ORDER BY e.id_equipement DESC")->fetchAll();
    }
}

class reclamationCarthage {
    private function db() { return config::getConnexion(); }
    public function mesReclamations(int $userId): array {
        $q=$this->db()->prepare("SELECT r.*, (SELECT COUNT(*) FROM reponses rp WHERE rp.id_reclamation=r.id_reclamation) AS nb_reponses FROM reclamations r WHERE r.id_utilisateur=:u ORDER BY r.date_reclamation DESC");
        $q->execute([':u'=>$userId]); return $q->fetchAll();
    }
    public function reponsesPourUtilisateur(int $userId): array {
        $q=$this->db()->prepare("SELECT rp.*,r.sujet FROM reponses rp JOIN reclamations r ON r.id_reclamation=rp.id_reclamation WHERE r.id_utilisateur=:u ORDER BY rp.date_reponse DESC");
        $q->execute([':u'=>$userId]); return $q->fetchAll();
    }
    public function creer(int $userId,array $d): void {
        $q=$this->db()->prepare("INSERT INTO reclamations (id_utilisateur,sujet,categorie,description) VALUES (:u,:s,:c,:d)");
        $q->execute([':u'=>$userId,':s'=>$d['sujet'],':c'=>$d['categorie'],':d'=>$d['description']]);
    }
    public function toutes(): array {
        return $this->db()->query("SELECT r.*,u.nom,u.prenom,u.email FROM reclamations r JOIN utilisateurs u ON u.id_utilisateur=r.id_utilisateur ORDER BY FIELD(r.statut,'nouvelle','en_cours','resolue','rejetee'),r.date_reclamation DESC")->fetchAll();
    }
    public function reponses(int $id): array {
        $q=$this->db()->prepare("SELECT rp.*,u.nom,u.prenom FROM reponses rp JOIN utilisateurs u ON u.id_utilisateur=rp.id_utilisateur WHERE rp.id_reclamation=:id ORDER BY rp.date_reponse ASC");
        $q->execute([':id'=>$id]); return $q->fetchAll();
    }
    public function repondre(int $id,int $adminId,string $message,string $statut): void {
        $db=$this->db(); $db->beginTransaction();
        try {
            $q=$db->prepare("INSERT INTO reponses (id_reclamation,id_utilisateur,message) SELECT id_reclamation,:u,:m FROM reclamations WHERE id_reclamation=:id");
            $q->execute([':u'=>$adminId,':m'=>$message,':id'=>$id]);
            if (!$q->rowCount()) throw new RuntimeException("Réclamation introuvable.");
            $s=$db->prepare("UPDATE reclamations SET statut=:s WHERE id_reclamation=:id");
            $s->execute([':s'=>$statut,':id'=>$id]); $db->commit();
        } catch(Throwable $e) { $db->rollBack(); throw $e; }
    }
    public function changerStatut(int $id,string $statut): void {
        $q=$this->db()->prepare("UPDATE reclamations SET statut=:s WHERE id_reclamation=:id");
        $q->execute([':s'=>$statut,':id'=>$id]);
    }
}

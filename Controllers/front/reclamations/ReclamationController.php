<?php
/** Requêtes SQL et logique métier des réclamations. */
require_once __DIR__ . '/../../../db.php';
require_once __DIR__ . '/../notifications/NotificationController.php';
require_once __DIR__ . '/ReponseController.php';

class ReclamationController
{
    private function db(): PDO { return config::getConnexion(); }

    public function mesReclamations(int $userId): array
    {
        $sql = "SELECT r.*,
                    (SELECT COUNT(*) FROM reponses rp WHERE rp.id_reclamation = r.id_reclamation) AS nb_reponses
                FROM reclamations r WHERE r.id_utilisateur = :utilisateur
                ORDER BY r.date_reclamation DESC";
        $q = $this->db()->prepare($sql);
        $q->execute([':utilisateur' => $userId]);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function creer(int $userId, array $donnees): void
    {
        $sujet = trim((string)($donnees['sujet'] ?? ''));
        $categorie = (string)($donnees['categorie'] ?? '');
        $description = trim((string)($donnees['description'] ?? ''));
        $categories = ['service', 'technique', 'medecin', 'pharmacie', 'autre'];
        if ($userId < 1 || $sujet === '' || mb_strlen($sujet) > 150 ||
            !in_array($categorie, $categories, true) || $description === '' || mb_strlen($description) > 5000) {
            throw new InvalidArgumentException('Le sujet, la catégorie et la description sont obligatoires.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $q = $db->prepare("INSERT INTO reclamations (id_utilisateur, sujet, categorie, description)
                               VALUES (:utilisateur, :sujet, :categorie, :description)");
            $q->execute([':utilisateur'=>$userId, ':sujet'=>$sujet, ':categorie'=>$categorie, ':description'=>$description]);
            $id = (int)$db->lastInsertId();

            $q = $db->prepare("INSERT INTO historique_reclamations (id_reclamation, statut, message)
                               VALUES (:id, 'nouvelle', 'Réclamation créée')");
            $q->execute([':id'=>$id]);
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('[CarthageSante][reclamation.creer] '.$e->getMessage());
            throw new RuntimeException("Impossible d'enregistrer la réclamation. Vérifiez la table historique_reclamations.");
        }

        try {
            (new NotificationController())->notifierEquipe('reclamation', 'Nouvelle réclamation',
                'Une nouvelle réclamation a été déposée : '.$sujet);
        } catch (Throwable $e) {
            error_log('[CarthageSante][notification.reclamation] '.$e->getMessage());
        }
    }

    public function toutes(): array
    {
        $sql = "SELECT r.*, u.nom, u.prenom, u.email
                FROM reclamations r JOIN utilisateurs u ON u.id_utilisateur = r.id_utilisateur
                ORDER BY FIELD(r.statut, 'nouvelle', 'en_cours', 'resolue', 'rejetee'), r.date_reclamation DESC";
        return $this->db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function historique(int $id, int $userId = 0): array
    {
        $sql = "SELECT h.* FROM historique_reclamations h
                JOIN reclamations r ON r.id_reclamation = h.id_reclamation
                WHERE h.id_reclamation = :id";
        $params = [':id'=>$id];
        if ($userId > 0) { $sql .= ' AND r.id_utilisateur = :utilisateur'; $params[':utilisateur'] = $userId; }
        $sql .= ' ORDER BY h.date_changement ASC, h.id_historique ASC';
        $q = $this->db()->prepare($sql);
        $q->execute($params);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function changerStatut(int $id, string $statut): void
    {
        $autorises = ['nouvelle', 'en_cours', 'resolue', 'rejetee'];
        if ($id < 1 || !in_array($statut, $autorises, true)) {
            throw new InvalidArgumentException('Identifiant ou statut invalide.');
        }

        $db = $this->db();
        try {
            $db->beginTransaction();
            $q = $db->prepare("SELECT id_utilisateur, statut FROM reclamations WHERE id_reclamation = :id FOR UPDATE");
            $q->execute([':id'=>$id]);
            $r = $q->fetch(PDO::FETCH_ASSOC);
            if (!$r) throw new RuntimeException('Réclamation introuvable.');

            if ($r['statut'] === $statut) {
                $db->commit();
                return;
            }

            $q = $db->prepare("UPDATE reclamations SET statut = :statut WHERE id_reclamation = :id");
            $q->execute([':statut'=>$statut, ':id'=>$id]);

            $message = 'Statut modifié : '.$r['statut'].' → '.$statut;
            $q = $db->prepare("INSERT INTO historique_reclamations (id_reclamation, statut, message)
                               VALUES (:id, :statut, :message)");
            $q->execute([':id'=>$id, ':statut'=>$statut, ':message'=>$message]);

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('[CarthageSante][reclamation.changerStatut] id='.$id.' statut='.$statut.' SQL='.$e->getMessage());
            throw new RuntimeException("Le changement n'a pas pu être enregistré. Vérifiez la table historique_reclamations et consultez le journal PHP.");
        }

        try {
            (new NotificationController())->notifierUtilisateur(
                (int)$r['id_utilisateur'], 'reclamation', 'Statut de votre réclamation modifié',
                'Votre réclamation #'.$id.' est maintenant : '.$statut, 'reclamations'
            );
        } catch (Throwable $e) {
            error_log('[CarthageSante][notification.statut] '.$e->getMessage());
        }
    }

    private ReponseController $reponseController;
    public function __construct() { $this->reponseController = new ReponseController(); }
    public function reponsesPourUtilisateur(int $userId): array { return $this->reponseController->pourUtilisateur($userId); }
    public function reponses(int $id): array { return $this->reponseController->pourReclamation($id); }
    public function repondre(int $id, int $adminId, string $message, string $statut): void
    { $this->reponseController->repondre($id, $adminId, $message, $statut); }
}
if (!class_exists('reclamationCarthage', false)) { class_alias(ReclamationController::class, 'reclamationCarthage'); }

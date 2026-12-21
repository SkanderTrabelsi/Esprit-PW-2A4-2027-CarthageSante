<?php
/** Requêtes SQL et logique métier des réclamations. */
require_once __DIR__ . '/../../../db.php';
require_once __DIR__ . '/../notifications/NotificationController.php';
require_once __DIR__ . '/ReponseController.php';

class ReclamationController
{
    private function db(): PDO
        {
            return config::getConnexion();
        }

    public function mesReclamations(int $userId): array
        {
            $sql = "SELECT r.*,
                        (SELECT COUNT(*) FROM reponses rp
                         WHERE rp.id_reclamation = r.id_reclamation) AS nb_reponses
                    FROM reclamations r
                    WHERE r.id_utilisateur = :utilisateur
                    ORDER BY r.date_reclamation DESC";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return $requete->fetchAll();
        }

    public function creer(int $userId, array $donnees): void
        {
            $sujet = trim((string) ($donnees['sujet'] ?? ''));
            $categorie = (string) ($donnees['categorie'] ?? '');
            $description = trim((string) ($donnees['description'] ?? ''));
            $categoriesAutorisees = ['service', 'technique', 'medecin', 'pharmacie', 'autre'];
    
            if ($userId < 1 || $sujet === '' || mb_strlen($sujet) > 150
                || !in_array($categorie, $categoriesAutorisees, true)
                || $description === '' || mb_strlen($description) > 5000) {
                throw new InvalidArgumentException(
                    'Le sujet, la catégorie et la description sont obligatoires et doivent respecter les limites autorisées.'
                );
            }
    
            $db = $this->db();
            $db->beginTransaction();
    
            try {
                $sql = "INSERT INTO reclamations (id_utilisateur, sujet, categorie, description)
                        VALUES (:utilisateur, :sujet, :categorie, :description)";
                $requete = $db->prepare($sql);
                $requete->execute([
                    ':utilisateur' => $userId,
                    ':sujet' => $sujet,
                    ':categorie' => $categorie,
                    ':description' => $description
                ]);
    
                $id = (int) $db->lastInsertId();
                $sql = "INSERT INTO historique_reclamations (id_reclamation, statut, message)
                        VALUES (:id, 'nouvelle', 'Réclamation créée')";
                $historique = $db->prepare($sql);
                $historique->execute([':id' => $id]);
    
                $db->commit();
    
                try {
                    (new NotificationController())->notifierEquipe(
                        'reclamation',
                        'Nouvelle réclamation',
                        'Une nouvelle réclamation a été déposée : ' . $sujet
                    );
                } catch (Throwable $erreur) {
                    error_log('Notification : ' . $erreur->getMessage());
                }
            } catch (Throwable $erreur) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $erreur;
            }
        }

    public function toutes(): array
        {
            $sql = "SELECT r.*, u.nom, u.prenom, u.email
                    FROM reclamations r
                    JOIN utilisateurs u ON u.id_utilisateur = r.id_utilisateur
                    ORDER BY FIELD(r.statut, 'nouvelle', 'en_cours', 'resolue', 'rejetee'),
                             r.date_reclamation DESC";
    
            return $this->db()->query($sql)->fetchAll();
        }

    public function historique(int $id, int $userId = 0): array
        {
            $sql = "SELECT h.*
                    FROM historique_reclamations h
                    JOIN reclamations r ON r.id_reclamation = h.id_reclamation
                    WHERE h.id_reclamation = :id";
            $parametres = [':id' => $id];
    
            if ($userId > 0) {
                $sql .= ' AND r.id_utilisateur = :utilisateur';
                $parametres[':utilisateur'] = $userId;
            }
    
            $sql .= ' ORDER BY h.date_changement ASC';
            $requete = $this->db()->prepare($sql);
            $requete->execute($parametres);
    
            return $requete->fetchAll();
        }

    public function changerStatut(int $id, string $statut): void
    {
        $statutsAutorises = ['nouvelle', 'en_cours', 'resolue', 'rejetee'];
        if ($id < 1 || !in_array($statut, $statutsAutorises, true)) {
            throw new InvalidArgumentException('Identifiant ou statut de réclamation invalide.');
        }

        $db = $this->db();
        $db->beginTransaction();
        try {
            $requete = $db->prepare(
                'SELECT id_utilisateur, statut FROM reclamations WHERE id_reclamation = :id FOR UPDATE'
            );
            $requete->execute([':id' => $id]);
            $reclamation = $requete->fetch(PDO::FETCH_ASSOC);

            if (!$reclamation) {
                throw new RuntimeException('La réclamation demandée est introuvable.');
            }

            $ancienStatut = (string) $reclamation['statut'];
            if ($ancienStatut === $statut) {
                $db->commit();
                return;
            }

            $update = $db->prepare(
                'UPDATE reclamations SET statut = :statut WHERE id_reclamation = :id'
            );
            $update->execute([':statut' => $statut, ':id' => $id]);

            $historique = $db->prepare(
                'INSERT INTO historique_reclamations (id_reclamation, statut, message)
                 VALUES (:id, :statut, :message)'
            );
            $historique->execute([
                ':id' => $id,
                ':statut' => $statut,
                ':message' => 'Statut modifié : ' . $ancienStatut . ' → ' . $statut
            ]);

            $patientId = (int) $reclamation['id_utilisateur'];
            $db->commit();
        } catch (Throwable $erreur) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('[CarthageSante][changerStatutReclamation] ' . $erreur->getMessage());
            throw $erreur;
        }

        // La notification est indépendante de la mise à jour SQL : une panne
        // du service de notification ne doit pas annuler le changement de statut.
        try {
            (new NotificationController())->notifierUtilisateur(
                $patientId,
                'reclamation',
                'Statut de votre réclamation modifié',
                'Votre réclamation #' . $id . ' est maintenant : ' . $statut,
                'reclamations'
            );
        } catch (Throwable $erreur) {
            error_log('[CarthageSante][notificationReclamation] ' . $erreur->getMessage());
        }
    }

    private ReponseController $reponseController;
    
        public function __construct() { $this->reponseController = new ReponseController(); }
        public function reponsesPourUtilisateur(int $userId): array { return $this->reponseController->pourUtilisateur($userId); }
        public function reponses(int $id): array { return $this->reponseController->pourReclamation($id); }
        public function repondre(int $id, int $adminId, string $message, string $statut): void { $this->reponseController->repondre($id, $adminId, $message, $statut); }
}

if (!class_exists('reclamationCarthage', false)) { class_alias(ReclamationController::class, 'reclamationCarthage'); }

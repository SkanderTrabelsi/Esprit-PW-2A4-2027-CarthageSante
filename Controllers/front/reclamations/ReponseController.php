<?php
/** Requêtes SQL et logique métier du module — déplacées dans le Controller. */
require_once __DIR__ . '/../../../db.php';
require_once __DIR__ . '/../notifications/NotificationController.php';

class ReponseController
{
    private function db(): PDO
        {
            return config::getConnexion();
        }

    public function pourUtilisateur(int $userId): array
        {
            $sql = "SELECT rp.*, r.sujet
                    FROM reponses rp
                    JOIN reclamations r ON r.id_reclamation = rp.id_reclamation
                    WHERE r.id_utilisateur = :utilisateur
                    ORDER BY rp.date_reponse DESC";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return $requete->fetchAll();
        }

    public function pourReclamation(int $id): array
        {
            $sql = "SELECT rp.*,
                           COALESCE(u.nom, '') AS nom,
                           COALESCE(u.prenom, 'Administration') AS prenom
                    FROM reponses rp
                    LEFT JOIN utilisateurs u ON u.id_utilisateur = rp.id_utilisateur
                    WHERE rp.id_reclamation = :id
                    ORDER BY rp.date_reponse ASC";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':id' => $id]);
    
            return $requete->fetchAll();
        }

    public function repondre(int $id, int $adminId, string $message, string $statut): void
        {
            $message = trim($message);
            if ($id < 1 || $adminId < 1 || mb_strlen($message) < 1 || mb_strlen($message) > 5000
                || !in_array($statut, ['en_cours', 'resolue', 'rejetee'], true)) {
                throw new InvalidArgumentException('Les données de la réponse sont invalides.');
            }

            $adminCheck = $this->db()->prepare(
                "SELECT 1 FROM utilisateurs WHERE id_utilisateur = :id AND role = 'admin' AND statut = 'actif'"
            );
            $adminCheck->execute([':id' => $adminId]);
            if (!$adminCheck->fetchColumn()) {
                throw new RuntimeException('Seul un administrateur actif peut répondre à une réclamation.');
            }

            $db = $this->db();
            $db->beginTransaction();
    
            try {
                $sql = "SELECT id_utilisateur, statut
                        FROM reclamations
                        WHERE id_reclamation = :id
                        FOR UPDATE";
                $requete = $db->prepare($sql);
                $requete->execute([':id' => $id]);
                $reclamation = $requete->fetch(PDO::FETCH_ASSOC);
    
                if (!$reclamation) {
                    throw new RuntimeException('Réclamation introuvable.');
                }
    
                $patientId = (int) $reclamation['id_utilisateur'];
                $ancienStatut = (string) $reclamation['statut'];
    
                $sql = "INSERT INTO reponses (id_reclamation, id_utilisateur, message)
                        VALUES (:reclamation, :admin, :message)";
                $requete = $db->prepare($sql);
                $requete->execute([
                    ':reclamation' => $id,
                    ':admin' => $adminId,
                    ':message' => $message
                ]);
    
                $sql = "UPDATE reclamations SET statut = :statut WHERE id_reclamation = :id";
                $requete = $db->prepare($sql);
                $requete->execute([':statut' => $statut, ':id' => $id]);
    
                if ($ancienStatut !== $statut) {
                    $sql = "INSERT INTO historique_reclamations (id_reclamation, statut, message)
                            VALUES (:id, :statut, :message)";
                    $historique = $db->prepare($sql);
                    $historique->execute([
                        ':id' => $id,
                        ':statut' => $statut,
                        ':message' => 'Réponse de l’administration — statut : '
                            . $ancienStatut . ' → ' . $statut
                    ]);
                }
    
                $db->commit();
            } catch (Throwable $erreur) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $erreur;
            }
    
            try {
                (new NotificationController())->notifierUtilisateur(
                    $patientId,
                    'reclamation',
                    'Nouvelle réponse de l’administration',
                    'Vous avez reçu une réponse pour votre réclamation #' . $id . '.',
                    'reclamations'
                );
            } catch (Throwable $erreur) {
                error_log('Notification : ' . $erreur->getMessage());
            }
        }
}

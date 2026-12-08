<?php
/** Requêtes SQL des notifications. */
require_once __DIR__ . '/../../../db.php';

class NotificationController
{
    private function db(): PDO
        {
            return config::getConnexion();
        }

    public function notifierUtilisateur(
            int $userId,
            string $type,
            string $titre,
            string $message,
            string $lien
        ): void {
            if (!in_array($type, ['urgence', 'reclamation'], true)) {
                throw new InvalidArgumentException('Type de notification invalide.');
            }
    
            $sql = "INSERT INTO notifications
                    (id_utilisateur, type_notification, titre, message, lien)
                    VALUES (:utilisateur, :type, :titre, :message, :lien)";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':utilisateur' => $userId,
                ':type' => $type,
                ':titre' => $titre,
                ':message' => $message,
                ':lien' => $lien
            ]);
        }

    public function notifierEquipe(string $type, string $titre, string $message): void
        {
            if (!in_array($type, ['urgence', 'reclamation'], true)) {
                return;
            }
    
            $lien = ($type === 'urgence') ? 'alertes' : 'reclamations';
            $sql = "INSERT INTO notifications
                    (id_utilisateur, type_notification, titre, message, lien)
                    SELECT id_utilisateur, :type, :titre, :message, :lien
                    FROM utilisateurs
                    WHERE role IN ('admin', 'medecin') AND statut = 'actif'";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':type' => $type,
                ':titre' => $titre,
                ':message' => $message,
                ':lien' => $lien
            ]);
        }

    public function pourUtilisateur(int $userId, int $limite = 12): array
        {
            $limite = max(1, min(50, $limite));
            $sql = "SELECT * FROM notifications
                    WHERE id_utilisateur = :utilisateur
                    ORDER BY lue ASC, date_creation DESC
                    LIMIT $limite";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return $requete->fetchAll(PDO::FETCH_ASSOC);
        }

    public function nombreNonLues(int $userId): int
        {
            $sql = "SELECT COUNT(*) FROM notifications
                    WHERE id_utilisateur = :utilisateur AND lue = 0";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return (int) $requete->fetchColumn();
        }

    public function marquerLue(int $notificationId, int $userId): ?string
        {
            $sql = "SELECT lien FROM notifications
                    WHERE id_notification = :id AND id_utilisateur = :utilisateur";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':id' => $notificationId,
                ':utilisateur' => $userId
            ]);
    
            $lien = $requete->fetchColumn();
            if ($lien === false) {
                return null;
            }
    
            $sql = "UPDATE notifications SET lue = 1
                    WHERE id_notification = :id AND id_utilisateur = :utilisateur";
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':id' => $notificationId,
                ':utilisateur' => $userId
            ]);
    
            return (string) $lien;
        }

    public function marquerLues(int $userId): void
        {
            $sql = "UPDATE notifications SET lue = 1 WHERE id_utilisateur = :utilisateur";
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
        }
}

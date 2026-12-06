<?php
/** Requêtes SQL et logique métier du module — déplacées dans le Controller. */
require_once __DIR__ . '/../../../db.php';
require_once __DIR__ . '/../notifications/NotificationController.php';

class EquipementController
{
    private function db(): PDO
        {
            return config::getConnexion();
        }

    public function ajouter(int $userId, array $donnees): void
        {
            $types = ['sang', 'materiel_medical', 'medicament', 'autre'];
            $groupes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    
            $idAlerte = (int) ($donnees['id_alerte'] ?? 0);
            $type = (string) ($donnees['type_besoin'] ?? '');
            $nom = trim((string) ($donnees['nom_equipement'] ?? ''));
            $description = trim((string) ($donnees['description'] ?? ''));
            $quantite = filter_var($donnees['quantite'] ?? null, FILTER_VALIDATE_INT);
            $groupe = trim((string) ($donnees['groupe_sanguin'] ?? ''));
    
            if ($idAlerte < 1 || !in_array($type, $types, true)
                || $nom === '' || mb_strlen($nom) > 150
                || $description === '' || mb_strlen($description) > 2000
                || $quantite === false || $quantite < 1 || $quantite > 100000
                || ($type === 'sang' && !in_array($groupe, $groupes, true))
                || ($groupe !== '' && !in_array($groupe, $groupes, true))) {
                throw new InvalidArgumentException(
                    "Tous les champs du besoin doivent être valides. Le groupe sanguin est obligatoire pour un besoin de sang."
                );
            }
    
            $sql = "INSERT INTO equipements_urgence
                    (id_alerte, type_besoin, nom_equipement, groupe_sanguin, quantite, description, statut)
                    SELECT a.id_alerte, :type, :nom, :groupe, :quantite, :description, 'recherche'
                    FROM alertes_urgence a
                    WHERE a.id_alerte = :alerte AND a.id_utilisateur = :utilisateur";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':type' => $type,
                ':nom' => $nom,
                ':groupe' => $groupe ?: null,
                ':quantite' => $quantite,
                ':description' => $description,
                ':alerte' => $idAlerte,
                ':utilisateur' => $userId
            ]);
    
            if ($requete->rowCount() === 0) {
                throw new RuntimeException('Alerte introuvable ou non autorisée.');
            }
        }

    public function pourUtilisateur(int $userId): array
        {
            $sql = "SELECT e.*, a.titre AS titre_alerte
                    FROM equipements_urgence e
                    JOIN alertes_urgence a ON a.id_alerte = e.id_alerte
                    WHERE a.id_utilisateur = :utilisateur
                    ORDER BY e.id_equipement DESC";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return $requete->fetchAll();
        }

    /** Alias conservé pour les Views existantes. */
    public function mesEquipements(int $userId): array
    {
        return $this->pourUtilisateur($userId);
    }

    public function tous(): array
        {
            $sql = "SELECT e.*, a.titre AS titre_alerte, u.nom, u.prenom
                    FROM equipements_urgence e
                    JOIN alertes_urgence a ON a.id_alerte = e.id_alerte
                    JOIN utilisateurs u ON u.id_utilisateur = a.id_utilisateur
                    ORDER BY e.id_equipement DESC";
    
            return $this->db()->query($sql)->fetchAll();
        }

    public function changerStatut(int $id, string $statut): void
        {
            $sql = "UPDATE equipements_urgence SET statut = :statut WHERE id_equipement = :id";
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':statut' => $statut,
                ':id' => $id
            ]);
        }
}

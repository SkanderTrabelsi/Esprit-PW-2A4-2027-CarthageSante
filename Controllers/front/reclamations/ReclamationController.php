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
        if ($id <= 0 || !in_array($statut, $statutsAutorises, true)) {
            throw new InvalidArgumentException('Identifiant ou statut de réclamation invalide.');
        }

        $db = $this->db();
        $patientId = 0;
        $ancienStatut = '';

        try {
            $db->beginTransaction();
            $select = $db->prepare(
                "SELECT id_utilisateur, statut FROM reclamations WHERE id_reclamation = :id LIMIT 1 FOR UPDATE"
            );
            $select->execute([':id' => $id]);
            $reclamation = $select->fetch(PDO::FETCH_ASSOC);
            if (!$reclamation) {
                throw new RuntimeException('Réclamation #' . $id . ' introuvable.');
            }

            $patientId = (int) $reclamation['id_utilisateur'];
            $ancienStatut = (string) $reclamation['statut'];

            if ($ancienStatut !== $statut) {
                $update = $db->prepare(
                    "UPDATE reclamations SET statut = :statut WHERE id_reclamation = :id"
                );
                $update->execute([':statut' => $statut, ':id' => $id]);

                $verification = $db->prepare(
                    "SELECT statut FROM reclamations WHERE id_reclamation = :id LIMIT 1"
                );
                $verification->execute([':id' => $id]);
                if ((string) $verification->fetchColumn() !== $statut) {
                    throw new RuntimeException('La base de données n’a pas enregistré le nouveau statut.');
                }

                $historique = $db->prepare(
                    "INSERT INTO historique_reclamations (id_reclamation, statut, message, date_changement)
                     VALUES (:id, :statut, :message, NOW())"
                );
                $historique->execute([
                    ':id' => $id,
                    ':statut' => $statut,
                    ':message' => 'Statut modifié : ' . $ancienStatut . ' → ' . $statut
                ]);
            }
            $db->commit();
        } catch (Throwable $erreur) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('[CarthageSante][changerStatut] reclamation=' . $id . ' statut=' . $statut . ' erreur=' . $erreur->getMessage());
            throw $erreur;
        }

        if ($patientId > 0 && $ancienStatut !== $statut) {
            try {
                (new NotificationController())->notifierUtilisateur(
                    $patientId,
                    'reclamation',
                    'Statut de votre réclamation modifié',
                    'Votre réclamation #' . $id . ' est maintenant : ' . $statut,
                    'reclamations'
                );
            } catch (Throwable $erreur) {
                error_log('[CarthageSante][notificationStatut] reclamation=' . $id . ' erreur=' . $erreur->getMessage());
            }
        }
    }

    /** Statistiques globales calculées directement depuis la base. */
    public function statistiques(): array
    {
        $sql = "SELECT COUNT(*) AS total,
                       SUM(statut = 'resolue' OR statut = 'rejetee') AS traitees,
                       SUM(statut = 'nouvelle' OR statut = 'en_cours') AS en_attente,
                       SUM(statut = 'nouvelle') AS nouvelles,
                       SUM(statut = 'en_cours') AS en_cours,
                       SUM(statut = 'resolue') AS resolues,
                       SUM(statut = 'rejetee') AS rejetees
                FROM reclamations";
        $totaux = $this->db()->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];
        foreach (['total','traitees','en_attente','nouvelles','en_cours','resolues','rejetees'] as $cle) {
            $totaux[$cle] = (int) ($totaux[$cle] ?? 0);
        }
        $totaux['taux_traitement'] = $totaux['total'] > 0
            ? round(($totaux['traitees'] / $totaux['total']) * 100, 1) : 0;
        return $totaux;
    }

    /** Nombre de réclamations par catégorie pour le graphique. */
    public function statistiquesParCategorie(): array
    {
        $sql = "SELECT COALESCE(NULLIF(categorie, ''), 'Non classée') AS categorie,
                       COUNT(*) AS total
                FROM reclamations
                GROUP BY categorie
                ORDER BY total DESC, categorie ASC";
        return $this->db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Évolution mensuelle sur les six derniers mois, y compris les mois vides. */
    public function evolutionMensuelle(int $nbMois = 6): array
    {
        $nbMois = max(1, min(24, $nbMois));
        $debut = new DateTime('first day of this month');
        $debut->modify('-' . ($nbMois - 1) . ' months');
        $sql = "SELECT DATE_FORMAT(date_reclamation, '%Y-%m') AS mois, COUNT(*) AS total
                FROM reclamations WHERE date_reclamation >= :debut
                GROUP BY DATE_FORMAT(date_reclamation, '%Y-%m') ORDER BY mois";
        $requete = $this->db()->prepare($sql);
        $requete->execute([':debut' => $debut->format('Y-m-d 00:00:00')]);
        $donnees = [];
        foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $donnees[$ligne['mois']] = (int) $ligne['total'];
        }
        $resultat = [];
        for ($i = 0; $i < $nbMois; $i++) {
            $mois = (clone $debut)->modify('+' . $i . ' months')->format('Y-m');
            $resultat[$mois] = $donnees[$mois] ?? 0;
        }
        return $resultat;
    }

    /** Données destinées au rapport imprimable/PDF. La priorité est facultative
     * car elle n'existe pas dans toutes les versions de la table reclamations. */
    public function donneesRapport(): array
    {
        $db = $this->db();
        $colonnes = $db->query("SHOW COLUMNS FROM reclamations")->fetchAll(PDO::FETCH_COLUMN);
        $colPriorite = in_array('priorite', $colonnes, true) ? 'priorite'
            : (in_array('niveau_priorite', $colonnes, true) ? 'niveau_priorite' : null);
        $champPriorite = $colPriorite ? "r.`" . $colPriorite . "` AS priorite" : "NULL AS priorite";
        $sql = "SELECT r.id_reclamation, r.sujet, r.categorie, r.statut,
                       r.date_reclamation, $champPriorite,
                       u.nom, u.prenom, u.email
                FROM reclamations r
                INNER JOIN utilisateurs u ON u.id_utilisateur = r.id_utilisateur
                ORDER BY r.date_reclamation DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    private ReponseController $reponseController;
    
        public function __construct() { $this->reponseController = new ReponseController(); }
        public function reponsesPourUtilisateur(int $userId): array { return $this->reponseController->pourUtilisateur($userId); }
        public function reponses(int $id): array { return $this->reponseController->pourReclamation($id); }
        public function repondre(int $id, int $adminId, string $message, string $statut): void { $this->reponseController->repondre($id, $adminId, $message, $statut); }
}

if (!class_exists('reclamationCarthage', false)) { class_alias(ReclamationController::class, 'reclamationCarthage'); }

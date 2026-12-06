<?php
/** Requêtes SQL et logique métier du module — déplacées dans le Controller. */
require_once __DIR__ . '/../../../db.php';
require_once __DIR__ . '/../notifications/NotificationController.php';

class UrgenceController
{
    private function db(): PDO
        {
            return config::getConnexion();
        }

    public function mesAlertes(int $userId): array
        {
            $sql = "SELECT a.*, af.id_medecin,
                           CONCAT(med.prenom, ' ', med.nom) AS medecin_affecte
                    FROM alertes_urgence a
                    LEFT JOIN affectations_urgence af ON af.id_alerte = a.id_alerte
                    LEFT JOIN medecins m ON m.id_medecin = af.id_medecin
                    LEFT JOIN utilisateurs med ON med.id_utilisateur = m.id_utilisateur
                    WHERE a.id_utilisateur = :utilisateur
                    ORDER BY a.date_creation DESC";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return $requete->fetchAll();
        }

    /** Retourne les médecins actifs et disponibles pour l’affectation manuelle. */
    public function listeMedecinsDisponibles(): array
    {
        $sql = "SELECT m.id_medecin, m.disponible, m.specialite,
                       u.prenom, u.nom, u.statut
                FROM medecins m
                INNER JOIN utilisateurs u ON u.id_utilisateur = m.id_utilisateur
                WHERE m.disponible = 1 AND u.statut = 'actif'
                ORDER BY u.nom ASC, u.prenom ASC";

        return $this->db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toutesAlertes(): array
        {
            $sql = "SELECT a.*, u.nom, u.prenom,
                           CONCAT(med.prenom, ' ', med.nom) AS medecin_affecte,
                           m.id_medecin
                    FROM alertes_urgence a
                    JOIN utilisateurs u ON u.id_utilisateur = a.id_utilisateur
                    LEFT JOIN affectations_urgence af ON af.id_alerte = a.id_alerte
                    LEFT JOIN medecins m ON m.id_medecin = af.id_medecin
                    LEFT JOIN utilisateurs med ON med.id_utilisateur = m.id_utilisateur
                    ORDER BY FIELD(a.niveau_priorite, 'critique', 'elevee', 'moyenne', 'faible'),
                             a.date_creation DESC";
    
            return $this->db()->query($sql)->fetchAll();
        }

    public function creerAlerte(int $userId, array $donnees): int
        {
            $typesUrgence = ['don_sang', 'medicale', 'materiel', 'autre'];
            $priorites = ['faible', 'moyenne', 'elevee', 'critique'];
            $typesBesoin = ['sang', 'materiel_medical', 'medicament', 'autre'];
            $groupes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    
            $titre = trim((string) ($donnees['titre'] ?? ''));
            $description = trim((string) ($donnees['description'] ?? ''));
            $localisation = trim((string) ($donnees['localisation'] ?? ''));
            $nomBesoin = trim((string) ($donnees['nom_equipement'] ?? ''));
            $descriptionBesoin = trim((string) ($donnees['description_equipement'] ?? ''));
            $typeBesoin = (string) ($donnees['type_besoin'] ?? '');
            $typeUrgence = (string) ($donnees['type_urgence'] ?? '');
            $priorite = (string) ($donnees['niveau_priorite'] ?? '');
            $groupe = trim((string) ($donnees['groupe_sanguin'] ?? ''));
            $quantite = filter_var($donnees['quantite'] ?? null, FILTER_VALIDATE_INT);
    
            $donneesInvalides = (
                $userId < 1
                || $titre === '' || mb_strlen($titre) > 150
                || !in_array($typeUrgence, $typesUrgence, true)
                || $description === '' || mb_strlen($description) > 5000
                || $localisation === '' || mb_strlen($localisation) > 255
                || !in_array($priorite, $priorites, true)
                || !in_array($typeBesoin, $typesBesoin, true)
                || $nomBesoin === '' || mb_strlen($nomBesoin) > 150
                || $descriptionBesoin === '' || mb_strlen($descriptionBesoin) > 2000
                || $quantite === false || $quantite < 1 || $quantite > 100000
                || ($typeBesoin === 'sang' && !in_array($groupe, $groupes, true))
                || ($groupe !== '' && !in_array($groupe, $groupes, true))
            );
    
            if ($donneesInvalides) {
                throw new InvalidArgumentException(
                    "Tous les champs de l'alerte et du besoin associé sont obligatoires et doivent être valides."
                );
            }
    
            $db = $this->db();
            $db->beginTransaction();
    
            try {
                $sql = "INSERT INTO alertes_urgence
                        (id_utilisateur, titre, type_urgence, description, localisation, niveau_priorite)
                        VALUES (:utilisateur, :titre, :type, :description, :localisation, :priorite)";
                $requete = $db->prepare($sql);
                $requete->execute([
                    ':utilisateur' => $userId,
                    ':titre' => $titre,
                    ':type' => $typeUrgence,
                    ':description' => $description,
                    ':localisation' => $localisation,
                    ':priorite' => $priorite
                ]);
    
                $idAlerte = (int) $db->lastInsertId();
    
                $sql = "INSERT INTO historique_urgences (id_alerte, statut, message)
                        VALUES (:alerte, 'en_attente', 'Alerte créée')";
                $historique = $db->prepare($sql);
                $historique->execute([':alerte' => $idAlerte]);
    
                $sql = "INSERT INTO equipements_urgence
                        (id_alerte, type_besoin, nom_equipement, groupe_sanguin, quantite, description, statut)
                        VALUES (:alerte, :type, :nom, :groupe, :quantite, :description, 'recherche')";
                $besoin = $db->prepare($sql);
                $besoin->execute([
                    ':alerte' => $idAlerte,
                    ':type' => $typeBesoin,
                    ':nom' => $nomBesoin,
                    ':groupe' => $groupe ?: null,
                    ':quantite' => $quantite,
                    ':description' => $descriptionBesoin
                ]);
    
                $db->commit();
    
                try {
                    (new NotificationController())->notifierEquipe(
                        'urgence',
                        'Nouvelle alerte d’urgence',
                        'Une nouvelle alerte a été créée : ' . $titre
                    );
                } catch (Throwable $erreur) {
                    error_log('Notification : ' . $erreur->getMessage());
                }
    
                return $idAlerte;
            } catch (Throwable $erreur) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $erreur;
            }
        }

    public function historiqueAlerte(int $id, int $userId = 0): array
        {
            $sql = "SELECT h.*
                    FROM historique_urgences h
                    JOIN alertes_urgence a ON a.id_alerte = h.id_alerte
                    WHERE h.id_alerte = :id";
            $parametres = [':id' => $id];
    
            if ($userId > 0) {
                $sql .= ' AND a.id_utilisateur = :utilisateur';
                $parametres[':utilisateur'] = $userId;
            }
    
            $sql .= ' ORDER BY h.date_changement ASC';
            $requete = $this->db()->prepare($sql);
            $requete->execute($parametres);
    
            return $requete->fetchAll();
        }

    private function affecterAlerteInterne(PDO $db, int $idAlerte, ?int $medecinForce = null): ?array
        {
            $sql = "SELECT id_affectation FROM affectations_urgence WHERE id_alerte = :alerte";
            $verification = $db->prepare($sql);
            $verification->execute([':alerte' => $idAlerte]);
    
            if ($verification->fetchColumn()) {
                return null;
            }
    
            if ($medecinForce !== null) {
                $sql = "SELECT m.id_medecin, m.id_utilisateur
                        FROM medecins m
                        JOIN utilisateurs u ON u.id_utilisateur = m.id_utilisateur
                        WHERE m.id_medecin = :medecin
                          AND m.disponible = 1 AND u.statut = 'actif'
                        FOR UPDATE";
                $requete = $db->prepare($sql);
                $requete->execute([':medecin' => $medecinForce]);
            } else {
                $sql = "SELECT m.id_medecin, m.id_utilisateur
                        FROM medecins m
                        JOIN utilisateurs u ON u.id_utilisateur = m.id_utilisateur
                        LEFT JOIN affectations_urgence af
                            ON af.id_medecin = m.id_medecin AND af.statut = 'affectee'
                        WHERE m.disponible = 1 AND u.statut = 'actif'
                        GROUP BY m.id_medecin, m.id_utilisateur
                        ORDER BY COUNT(af.id_affectation), m.id_medecin
                        LIMIT 1 FOR UPDATE";
                $requete = $db->query($sql);
            }
    
            $medecin = $requete->fetch(PDO::FETCH_ASSOC);
            if (!$medecin) {
                return null;
            }
    
            $sql = "INSERT INTO affectations_urgence (id_alerte, id_medecin)
                    VALUES (:alerte, :medecin)";
            $ajout = $db->prepare($sql);
            $ajout->execute([
                ':alerte' => $idAlerte,
                ':medecin' => $medecin['id_medecin']
            ]);
    
            return [
                'id_medecin' => (int) $medecin['id_medecin'],
                'id_utilisateur' => (int) $medecin['id_utilisateur']
            ];
        }

    public function changerStatutAlerte(int $id, string $statut): void
        {
            $db = $this->db();
            $db->beginTransaction();
            $medecinAffecte = null;
            $patientId = 0;
            $ancienStatut = '';
    
            try {
                $sql = "SELECT id_utilisateur, statut
                        FROM alertes_urgence
                        WHERE id_alerte = :id
                        FOR UPDATE";
                $requete = $db->prepare($sql);
                $requete->execute([':id' => $id]);
                $alerte = $requete->fetch(PDO::FETCH_ASSOC);
    
                if (!$alerte) {
                    throw new RuntimeException('Alerte introuvable.');
                }
    
                $patientId = (int) $alerte['id_utilisateur'];
                $ancienStatut = (string) $alerte['statut'];
    
                if ($ancienStatut !== $statut) {
                    $sql = "UPDATE alertes_urgence SET statut = :statut WHERE id_alerte = :id";
                    $requete = $db->prepare($sql);
                    $requete->execute([':statut' => $statut, ':id' => $id]);
    
                    $sql = "INSERT INTO historique_urgences (id_alerte, statut, message)
                            VALUES (:id, :statut, :message)";
                    $historique = $db->prepare($sql);
                    $historique->execute([
                        ':id' => $id,
                        ':statut' => $statut,
                        ':message' => 'Statut modifié : ' . $ancienStatut . ' → ' . $statut
                    ]);
                }
    
                if ($statut === 'traitee') {
                    $sql = "UPDATE affectations_urgence
                            SET statut = 'terminee' WHERE id_alerte = :alerte";
                    $requete = $db->prepare($sql);
                    $requete->execute([':alerte' => $id]);
                }
    
                $db->commit();
            } catch (Throwable $erreur) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $erreur;
            }
    
            try {
                if ($ancienStatut !== $statut) {
                    (new NotificationController())->notifierUtilisateur(
                        $patientId,
                        'urgence',
                        'Mise à jour de votre urgence',
                        'Le statut de votre alerte #' . $id . ' est maintenant : ' . $statut,
                        'alertes'
                    );
                }
    
                if ($medecinAffecte) {
                    $notifications = new NotificationController();
                    $notifications->notifierUtilisateur(
                        $medecinAffecte['id_utilisateur'],
                        'urgence',
                        'Urgence affectée',
                        'Une urgence vous a été affectée : #' . $id,
                        'espace_medecin'
                    );
                    $notifications->notifierUtilisateur(
                        $patientId,
                        'urgence',
                        'Médecin affecté à votre urgence',
                        'Un médecin a été affecté à votre alerte #' . $id . '.',
                        'alertes'
                    );
                }
            } catch (Throwable $erreur) {
                error_log('Notification : ' . $erreur->getMessage());
            }
        }

    public function affecterAlerteManuellement(int $idAlerte, int $idMedecin): void
        {
            $db = $this->db();
            $db->beginTransaction();
            try {
                $check = $db->prepare("SELECT id_utilisateur, titre, statut FROM alertes_urgence WHERE id_alerte = :id FOR UPDATE");
                $check->execute([':id' => $idAlerte]);
                $alerte = $check->fetch(PDO::FETCH_ASSOC);
                if (!$alerte) throw new RuntimeException('Alerte introuvable.');
                if (in_array($alerte['statut'], ['traitee', 'annulee'], true)) throw new RuntimeException('Impossible d’affecter une alerte clôturée.');
    
                $med = $db->prepare("SELECT m.id_medecin, m.id_utilisateur FROM medecins m JOIN utilisateurs u ON u.id_utilisateur=m.id_utilisateur WHERE m.id_medecin=:id AND m.disponible=1 AND u.statut='actif' FOR UPDATE");
                $med->execute([':id' => $idMedecin]);
                $medecin = $med->fetch(PDO::FETCH_ASSOC);
                if (!$medecin) throw new RuntimeException('Ce médecin n’est pas disponible ou actif.');
    
                $ancien = $db->prepare("SELECT id_medecin FROM affectations_urgence WHERE id_alerte=:id");
                $ancien->execute([':id' => $idAlerte]);
                $ancienMedecin = $ancien->fetchColumn();
                if ($ancienMedecin !== false) {
                    if ((int)$ancienMedecin === $idMedecin) throw new RuntimeException('Cette alerte est déjà affectée à ce médecin.');
                    throw new RuntimeException('Cette alerte est déjà affectée.');
                }
    
                $ajout = $db->prepare("INSERT INTO affectations_urgence (id_alerte,id_medecin,statut) VALUES (:alerte,:medecin,'affectee')");
                $ajout->execute([':alerte'=>$idAlerte, ':medecin'=>$idMedecin]);
                $db->commit();
    
                $notifications = new NotificationController();
                $notifications->notifierUtilisateur((int)$medecin['id_utilisateur'], 'urgence', 'Nouvelle urgence affectée', 'L’alerte « '.$alerte['titre'].' » (#'.$idAlerte.') vous a été affectée. Consultez votre espace médecin.', 'espace_medecin');
                $notifications->notifierUtilisateur((int)$alerte['id_utilisateur'], 'urgence', 'Médecin affecté à votre urgence', 'Un médecin a été affecté à votre alerte #'.$idAlerte.'.', 'alertes');
            } catch (Throwable $e) {
                if ($db->inTransaction()) $db->rollBack();
                throw $e;
            }
        }

    /** Alias conservé pour la View admin qui appelle affecterAlerte(). */
    public function affecterAlerte(int $idAlerte, int $idMedecin): void
    {
        $this->affecterAlerteManuellement($idAlerte, $idMedecin);
    }

    public function changerStatutParMedecin(int $idAlerte, int $idUtilisateur, string $statut): void
        {
            if (!in_array($statut, ['en_cours', 'traitee'], true)) throw new InvalidArgumentException('Statut invalide.');
            $db = $this->db();
            $sql = "SELECT a.id_utilisateur, a.statut FROM alertes_urgence a
                    JOIN affectations_urgence af ON af.id_alerte=a.id_alerte AND af.statut='affectee'
                    JOIN medecins m ON m.id_medecin=af.id_medecin
                    WHERE a.id_alerte=:alerte AND m.id_utilisateur=:utilisateur FOR UPDATE";
            $db->beginTransaction();
            try {
                $q=$db->prepare($sql); $q->execute([':alerte'=>$idAlerte, ':utilisateur'=>$idUtilisateur]);
                $alerte=$q->fetch(PDO::FETCH_ASSOC);
                if (!$alerte) throw new RuntimeException('Cette alerte ne vous est pas affectée.');
                if ($alerte['statut'] !== $statut) {
                    $u=$db->prepare("UPDATE alertes_urgence SET statut=:statut WHERE id_alerte=:id");
                    $u->execute([':statut'=>$statut, ':id'=>$idAlerte]);
                    $h=$db->prepare("INSERT INTO historique_urgences (id_alerte,statut,message) VALUES (:id,:statut,:message)");
                    $h->execute([':id'=>$idAlerte, ':statut'=>$statut, ':message'=>'Statut mis à jour par le médecin : '.$statut]);
                    if ($statut === 'traitee') {
                        $fin=$db->prepare("UPDATE affectations_urgence SET statut='terminee' WHERE id_alerte=:id AND statut='affectee'");
                        $fin->execute([':id'=>$idAlerte]);
                    }
                }
                $db->commit();
                (new NotificationController())->notifierUtilisateur((int)$alerte['id_utilisateur'], 'urgence', 'Mise à jour de votre urgence', 'Le médecin a mis à jour le statut de votre alerte #'.$idAlerte.' : '.$statut, 'alertes');
            } catch (Throwable $e) {
                if ($db->inTransaction()) $db->rollBack();
                throw $e;
            }
        }

    public function medecinsDisponibilite(): array
        {
            $sql = "SELECT m.id_medecin, m.specialite, m.disponible,
                           u.id_utilisateur, u.nom, u.prenom, u.email, u.statut,
                           (SELECT COUNT(*) FROM affectations_urgence af
                            WHERE af.id_medecin = m.id_medecin AND af.statut = 'affectee')
                           AS affectations_actives
                    FROM medecins m
                    JOIN utilisateurs u ON u.id_utilisateur = m.id_utilisateur
                    ORDER BY u.nom, u.prenom";
    
            return $this->db()->query($sql)->fetchAll();
        }

    public function changerDisponibiliteMedecin(int $idMedecin, bool $disponible): void
        {
            $sql = "UPDATE medecins SET disponible = :disponible WHERE id_medecin = :id";
            $requete = $this->db()->prepare($sql);
            $requete->execute([
                ':disponible' => $disponible ? 1 : 0,
                ':id' => $idMedecin
            ]);
    
            if ($disponible) {
                $this->affecterUrgencesEnAttente($idMedecin);
            }
        }

    public function affecterUrgencesEnAttente(int $idMedecin): void
        {
            $db = $this->db();
            $db->beginTransaction();
            $affectations = [];
    
            try {
                $sql = "SELECT a.id_alerte, a.id_utilisateur
                        FROM alertes_urgence a
                        LEFT JOIN affectations_urgence af ON af.id_alerte = a.id_alerte
                        WHERE a.statut = 'en_cours' AND af.id_affectation IS NULL
                        ORDER BY FIELD(a.niveau_priorite, 'critique', 'elevee', 'moyenne', 'faible'),
                                 a.date_creation
                        LIMIT 20 FOR UPDATE";
                $requete = $db->query($sql);
    
                foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $alerte) {
                    $medecin = $this->affecterAlerteInterne($db, (int) $alerte['id_alerte'], $idMedecin);
    
                    if ($medecin) {
                        $affectations[] = [
                            'id_alerte' => (int) $alerte['id_alerte'],
                            'patient' => (int) $alerte['id_utilisateur'],
                            'medecin' => $medecin['id_utilisateur']
                        ];
                    }
                }
    
                $db->commit();
            } catch (Throwable $erreur) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $erreur;
            }
    
            foreach ($affectations as $affectation) {
                try {
                    $notifications = new NotificationController();
                    $notifications->notifierUtilisateur(
                        $affectation['medecin'],
                        'urgence',
                        'Urgence affectée',
                        'Une urgence vous a été affectée : #' . $affectation['id_alerte'],
                        'espace_medecin'
                    );
                    $notifications->notifierUtilisateur(
                        $affectation['patient'],
                        'urgence',
                        'Médecin affecté à votre urgence',
                        'Un médecin a été affecté à votre alerte #' . $affectation['id_alerte'] . '.',
                        'alertes'
                    );
                } catch (Throwable $erreur) {
                    error_log('Notification : ' . $erreur->getMessage());
                }
            }
        }

    public function toutesAffectations(): array
        {
            $sql = "SELECT af.*, a.titre, a.niveau_priorite,
                           a.statut AS statut_alerte,
                           patient.prenom AS patient_prenom, patient.nom AS patient_nom,
                           med.prenom AS medecin_prenom, med.nom AS medecin_nom,
                           m.specialite
                    FROM affectations_urgence af
                    JOIN alertes_urgence a ON a.id_alerte = af.id_alerte
                    JOIN utilisateurs patient ON patient.id_utilisateur = a.id_utilisateur
                    JOIN medecins m ON m.id_medecin = af.id_medecin
                    JOIN utilisateurs med ON med.id_utilisateur = m.id_utilisateur
                    ORDER BY af.date_affectation DESC";
    
            return $this->db()->query($sql)->fetchAll();
        }

    public function mesAffectationsMedecin(int $userId): array
        {
            $sql = "SELECT af.*, a.titre, a.type_urgence, a.description,
                           a.localisation, a.niveau_priorite,
                           a.statut AS statut_alerte, a.date_creation,
                           patient.prenom AS patient_prenom,
                           patient.nom AS patient_nom,
                           patient.telephone AS patient_telephone
                    FROM affectations_urgence af
                    JOIN alertes_urgence a ON a.id_alerte = af.id_alerte
                    JOIN medecins m ON m.id_medecin = af.id_medecin
                    JOIN utilisateurs patient ON patient.id_utilisateur = a.id_utilisateur
                    WHERE m.id_utilisateur = :utilisateur
                    ORDER BY af.date_affectation DESC";
    
            $requete = $this->db()->prepare($sql);
            $requete->execute([':utilisateur' => $userId]);
    
            return $requete->fetchAll();
        }
}

if (!class_exists('urgenceCarthage', false)) { class_alias(UrgenceController::class, 'urgenceCarthage'); }

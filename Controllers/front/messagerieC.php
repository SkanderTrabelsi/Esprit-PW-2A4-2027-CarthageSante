<?php

require_once __DIR__ . '/../../db.php';

class messagerieC
{
    // Récupérer id_medecin à partir de id_utilisateur
    public function idMedecinParUtilisateur($idUtilisateur)
    {
        $db = config::getConnexion();

        try {
            $sql = "SELECT id_medecin
                    FROM medecins
                    WHERE id_utilisateur = :id_utilisateur";

            $query = $db->prepare($sql);
            $query->execute([
                'id_utilisateur' => $idUtilisateur
            ]);

            return $query->fetchColumn();

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
        // Vérifier si le médecin et le patient ont un rendez-vous autorisé
    public function relationAutorisee($idPatient, $idMedecin)
    {
        $db = config::getConnexion();

        try {
            $sql = "SELECT COUNT(*)
                    FROM rendez_vous
                    WHERE id_patient = :id_patient
                    AND id_medecin = :id_medecin
                    AND statut IN ('confirme', 'termine')";

            $query = $db->prepare($sql);
            $query->execute([
                'id_patient' => $idPatient,
                'id_medecin' => $idMedecin
            ]);

            return $query->fetchColumn() > 0;

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }

    // Récupérer une conversation existante ou la créer
    public function getOuCreerConversation($idPatient, $idMedecin)
    {
        $db = config::getConnexion();

        try {
            // Vérifier si la relation patient-médecin est autorisée
            if (!$this->relationAutorisee($idPatient, $idMedecin)) {
                return false;
            }

            // Chercher une conversation existante
            $sql = "SELECT id_conversation
                    FROM conversations
                    WHERE id_patient = :id_patient
                    AND id_medecin = :id_medecin";

            $query = $db->prepare($sql);
            $query->execute([
                'id_patient' => $idPatient,
                'id_medecin' => $idMedecin
            ]);

            $idConversation = $query->fetchColumn();

            // Si elle existe, retourner son ID
            if ($idConversation) {
                return $idConversation;
            }

            // Sinon, créer une nouvelle conversation
            $sql = "INSERT INTO conversations (id_patient, id_medecin)
                    VALUES (:id_patient, :id_medecin)";

            $query = $db->prepare($sql);
            $query->execute([
                'id_patient' => $idPatient,
                'id_medecin' => $idMedecin
            ]);

            return $db->lastInsertId();

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }

    // Afficher les messages d'une conversation
    // Afficher les messages d'une conversation autorisée
    public function listeMessages($idConversation, $idUtilisateur, $role)
    {
        $db = config::getConnexion();

        try {
            // Vérifier les droits d'accès
            if (!$this->conversationAutorisee(
                $idConversation,
                $idUtilisateur,
                $role
            )) {
                return [];
            }

            $sql = "SELECT m.*, u.nom, u.prenom, u.role
                    FROM messages m
                    INNER JOIN utilisateurs u
                    ON m.id_expediteur = u.id_utilisateur
                    WHERE m.id_conversation = :id_conversation
                    ORDER BY m.date_envoi ASC";

            $query = $db->prepare($sql);
            $query->execute([
                'id_conversation' => $idConversation
            ]);

            return $query->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
    // Envoyer un message
    public function envoyerMessage($idConversation, $idExpediteur, $contenu)
    {
        $db = config::getConnexion();

        try {
            // Récupérer les informations de la conversation
            $sql = "SELECT id_patient, id_medecin
                    FROM conversations
                    WHERE id_conversation = :id_conversation";

            $query = $db->prepare($sql);
            $query->execute([
                'id_conversation' => $idConversation
            ]);

            $conversation = $query->fetch(PDO::FETCH_ASSOC);

            if (!$conversation) {
                return false;
            }

            // Vérifier que l'expéditeur est le patient ou le médecin concerné
            $sql = "SELECT COUNT(*)
                    FROM utilisateurs
                    WHERE id_utilisateur = :id_expediteur
                    AND (
                        (id_utilisateur = :id_patient AND role = 'patient')
                        OR
                        (id_utilisateur = (
                            SELECT id_utilisateur
                            FROM medecins
                            WHERE id_medecin = :id_medecin
                        ) AND role = 'medecin')
                    )";

            $query = $db->prepare($sql);
            $query->execute([
                'id_expediteur' => $idExpediteur,
                'id_patient' => $conversation['id_patient'],
                'id_medecin' => $conversation['id_medecin']
            ]);

            if ($query->fetchColumn() == 0) {
                return false;
            }

            // Vérifier que le rendez-vous est toujours autorisé
            if (!$this->relationAutorisee(
                $conversation['id_patient'],
                $conversation['id_medecin']
            )) {
                return false;
            }

            // Enregistrer le message
            $sql = "INSERT INTO messages
                    (id_conversation, id_expediteur, contenu)
                    VALUES (:id_conversation, :id_expediteur, :contenu)";

            $query = $db->prepare($sql);
            return $query->execute([
                'id_conversation' => $idConversation,
                'id_expediteur' => $idExpediteur,
                'contenu' => trim($contenu)
            ]);

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
    // Vérifier si un utilisateur a accès à une conversation
    public function conversationAutorisee($idConversation, $idUtilisateur, $role)
    {
        $db = config::getConnexion();

        try {
            $sql = "SELECT c.id_patient, c.id_medecin, m.id_utilisateur
                    FROM conversations c
                    INNER JOIN medecins m
                    ON c.id_medecin = m.id_medecin
                    WHERE c.id_conversation = :id_conversation";

            $query = $db->prepare($sql);
            $query->execute([
                'id_conversation' => $idConversation
            ]);

            $conversation = $query->fetch(PDO::FETCH_ASSOC);

            if (!$conversation) {
                return false;
            }

            if ($role === 'patient') {
                $acces = ($conversation['id_patient'] == $idUtilisateur);
            } elseif ($role === 'medecin') {
                $acces = ($conversation['id_utilisateur'] == $idUtilisateur);
            } else {
                return false;
            }

            if (!$acces) {
                return false;
            }

            return $this->relationAutorisee(
                $conversation['id_patient'],
                $conversation['id_medecin']
            );

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
    // Afficher les conversations d'un patient ou d'un médecin
    public function listeConversations($idUtilisateur, $role)
    {
        $db = config::getConnexion();

        try {
            if ($role === 'patient') {

                $sql = "SELECT c.*, 
                               u.nom AS nom_medecin,
                               u.prenom AS prenom_medecin,
                               (SELECT contenu
                                FROM messages
                                WHERE id_conversation = c.id_conversation
                                ORDER BY date_envoi DESC
                                LIMIT 1) AS dernier_message
                        FROM conversations c
                        INNER JOIN medecins m
                            ON c.id_medecin = m.id_medecin
                        INNER JOIN utilisateurs u
                            ON m.id_utilisateur = u.id_utilisateur
                        WHERE c.id_patient = :id_utilisateur
                        AND EXISTS (
                            SELECT 1
                            FROM rendez_vous r
                            WHERE r.id_patient = c.id_patient
                            AND r.id_medecin = c.id_medecin
                            AND r.statut IN ('confirme', 'termine')
                        )
                        ORDER BY c.date_creation DESC";

            } elseif ($role === 'medecin') {

                $sql = "SELECT c.*, 
                               u.nom AS nom_patient,
                               u.prenom AS prenom_patient,
                               (SELECT contenu
                                FROM messages
                                WHERE id_conversation = c.id_conversation
                                ORDER BY date_envoi DESC
                                LIMIT 1) AS dernier_message
                        FROM conversations c
                        INNER JOIN medecins m
                            ON c.id_medecin = m.id_medecin
                        INNER JOIN utilisateurs u
                            ON c.id_patient = u.id_utilisateur
                        WHERE m.id_utilisateur = :id_utilisateur
                        AND EXISTS (
                            SELECT 1
                            FROM rendez_vous r
                            WHERE r.id_patient = c.id_patient
                            AND r.id_medecin = c.id_medecin
                            AND r.statut IN ('confirme', 'termine')
                        )
                        ORDER BY c.date_creation DESC";

            } else {
                return [];
            }

            $query = $db->prepare($sql);
            $query->execute([
                'id_utilisateur' => $idUtilisateur
            ]);

            return $query->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
    // Marquer les messages reçus comme lus
    public function marquerMessagesLus($idConversation, $idUtilisateur, $role)
    {
        $db = config::getConnexion();

        try {
            // Vérifier que l'utilisateur a accès à la conversation
            if (!$this->conversationAutorisee(
                $idConversation,
                $idUtilisateur,
                $role
            )) {
                return false;
            }

            // Marquer uniquement les messages envoyés par l'autre personne
            $sql = "UPDATE messages
                    SET lu = 1
                    WHERE id_conversation = :id_conversation
                    AND id_expediteur != :id_utilisateur";

            $query = $db->prepare($sql);

            return $query->execute([
                'id_conversation' => $idConversation,
                'id_utilisateur' => $idUtilisateur
            ]);

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }
}
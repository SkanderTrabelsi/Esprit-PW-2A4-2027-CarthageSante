<?php
/**
 * controllers/front/ReponsePostController.php
 * Module Forum (front-office) — gestion des réponses aux posts.
 *
 * Hypothèse : config.php à la racine du projet expose config::getConnexion()
 * qui retourne un objet PDO. Adaptez le require_once et la méthode db() si
 * votre projet utilise un autre nom de fichier ou de classe.
 */
require_once __DIR__ . '/../../config.php';

class ReponsePostController
{
    private function db(): PDO
    {
        return config::getConnexion();
    }

    /**
     * Liste des réponses d'un post, de la plus ancienne à la plus récente,
     * avec l'auteur (nom, prénom, rôle), le nombre de likes / dislikes
     * et la réaction de l'utilisateur connecté ($id_utilisateur).
     */
    public function liste_reponses(int $id_post, ?int $id_utilisateur = null): array
    {
        try {
            $stmt = $this->db()->prepare(
                "SELECT r.id_reponse_post, r.id_post, r.id_utilisateur,
                        r.contenu, r.date_reponse,
                        u.nom, u.prenom, u.role,
                        (SELECT COUNT(*) FROM reactions_reponse x
                          WHERE x.id_reponse_post = r.id_reponse_post AND x.type = 'like') AS nb_likes,
                        (SELECT COUNT(*) FROM reactions_reponse x
                          WHERE x.id_reponse_post = r.id_reponse_post AND x.type = 'dislike') AS nb_dislikes,
                        (SELECT x.type FROM reactions_reponse x
                          WHERE x.id_reponse_post = r.id_reponse_post AND x.id_utilisateur = :me) AS ma_reaction
                 FROM reponses_post r
                 JOIN utilisateurs u ON u.id_utilisateur = r.id_utilisateur
                 WHERE r.id_post = :id_post
                 ORDER BY r.date_reponse ASC"
            );
            $stmt->execute(['id_post' => $id_post, 'me' => $id_utilisateur]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('liste_reponses : ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Ajoute une réponse à un post public.
     *
     * @return int|false id de la nouvelle réponse, ou false en cas d'erreur
     */
    public function addreponse(int $id_post, int $id_utilisateur, string $contenu)
    {
        $contenu = trim($contenu);
        if ($contenu === '') {
            return false;
        }

        try {
            $pdo = $this->db();

            // On ne répond pas à un post inexistant ou modéré
            $check = $pdo->prepare(
                "SELECT 1 FROM posts WHERE id_post = :id_post AND statut = 'public'"
            );
            $check->execute(['id_post' => $id_post]);
            if (!$check->fetchColumn()) {
                return false;
            }

            $stmt = $pdo->prepare(
                "INSERT INTO reponses_post (id_post, id_utilisateur, contenu)
                 VALUES (:id_post, :id_utilisateur, :contenu)"
            );
            $stmt->execute([
                'id_post'        => $id_post,
                'id_utilisateur' => $id_utilisateur,
                'contenu'        => $contenu,
            ]);
            return (int) $pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log('addreponse : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Supprime une réponse. Seul son auteur peut le faire.
     */
    public function removereponse(int $id_reponse_post, int $id_utilisateur): bool
    {
        try {
            $stmt = $this->db()->prepare(
                "DELETE FROM reponses_post
                 WHERE id_reponse_post = :id_reponse_post
                   AND id_utilisateur = :id_utilisateur"
            );
            $stmt->execute([
                'id_reponse_post' => $id_reponse_post,
                'id_utilisateur'  => $id_utilisateur,
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('removereponse : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Modifie le contenu d'une réponse. Seul son auteur peut le faire.
     */
    public function modifyreponse(int $id_reponse_post, int $id_utilisateur, string $contenu): bool
    {
        $contenu = trim($contenu);
        if ($contenu === '') {
            return false;
        }

        try {
            $pdo = $this->db();

            // Vérifie que la réponse existe et appartient bien à l'utilisateur
            $check = $pdo->prepare(
                "SELECT 1 FROM reponses_post
                 WHERE id_reponse_post = :id_reponse_post
                   AND id_utilisateur = :id_utilisateur"
            );
            $check->execute([
                'id_reponse_post' => $id_reponse_post,
                'id_utilisateur'  => $id_utilisateur,
            ]);
            if (!$check->fetchColumn()) {
                return false;
            }

            $stmt = $pdo->prepare(
                "UPDATE reponses_post
                 SET contenu = :contenu
                 WHERE id_reponse_post = :id_reponse_post
                   AND id_utilisateur = :id_utilisateur"
            );
            return $stmt->execute([
                'contenu'         => $contenu,
                'id_reponse_post' => $id_reponse_post,
                'id_utilisateur'  => $id_utilisateur,
            ]);
        } catch (PDOException $e) {
            error_log('modifyreponse : ' . $e->getMessage());
            return false;
        }
    }
}
<?php
/**
 * controllers/front/PostController.php
 * Module Forum (front-office) — gestion des posts.
 *
 * Hypothèse : config.php à la racine du projet expose config::getConnexion()
 * qui retourne un objet PDO. Adaptez le require_once et la méthode db() si
 * votre projet utilise un autre nom de fichier ou de classe.
 */
require_once __DIR__ . '/../../config.php';

class PostController
{
    private const TYPES = ['question', 'information'];

    private function db(): PDO
    {
        return config::getConnexion();
    }

    /**
     * Liste des posts publics, du plus récent au plus ancien.
     * Chaque ligne contient aussi le nom/prénom de l'auteur, le nombre de réponses,
     * le nombre de likes / dislikes et la réaction de l'utilisateur connecté.
     *
     * @param string|null $type 'question' ou 'information' pour filtrer (null = tous)
     * @param int|null $id_utilisateur utilisateur connecté (pour ma_reaction), ou null
     * @return array
     */
    public function liste_posts(?string $type = null, ?int $id_utilisateur = null): array
    {
        $sql = "SELECT p.id_post, p.id_utilisateur, p.contenu, p.type,
                       p.date_publication, p.statut,
                       u.nom, u.prenom,
                       (SELECT COUNT(*) FROM reponses_post r
                         WHERE r.id_post = p.id_post) AS nb_reponses,
                       (SELECT COUNT(*) FROM reactions_post x
                         WHERE x.id_post = p.id_post AND x.type = 'like') AS nb_likes,
                       (SELECT COUNT(*) FROM reactions_post x
                         WHERE x.id_post = p.id_post AND x.type = 'dislike') AS nb_dislikes,
                       (SELECT x.type FROM reactions_post x
                         WHERE x.id_post = p.id_post AND x.id_utilisateur = :me) AS ma_reaction
                FROM posts p
                JOIN utilisateurs u ON u.id_utilisateur = p.id_utilisateur
                WHERE p.statut = 'public'";
        $params = ['me' => $id_utilisateur];

        if ($type !== null && in_array($type, self::TYPES, true)) {
            $sql .= " AND p.type = :type";
            $params['type'] = $type;
        }
        $sql .= " ORDER BY p.date_publication DESC";

        try {
            $stmt = $this->db()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('liste_posts : ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Un seul post (avec auteur, likes, dislikes et réaction de l'utilisateur connecté).
     * Sert à la page détail et au formulaire de modification.
     *
     * @return array|null null si le post n'existe pas
     */
    public function get_post(int $id_post, ?int $id_utilisateur = null): ?array
    {
        try {
            $stmt = $this->db()->prepare(
                "SELECT p.id_post, p.id_utilisateur, p.contenu, p.type,
                        p.date_publication, p.statut,
                        u.nom, u.prenom,
                        (SELECT COUNT(*) FROM reactions_post x
                          WHERE x.id_post = p.id_post AND x.type = 'like') AS nb_likes,
                        (SELECT COUNT(*) FROM reactions_post x
                          WHERE x.id_post = p.id_post AND x.type = 'dislike') AS nb_dislikes,
                        (SELECT x.type FROM reactions_post x
                          WHERE x.id_post = p.id_post AND x.id_utilisateur = :me) AS ma_reaction
                 FROM posts p
                 JOIN utilisateurs u ON u.id_utilisateur = p.id_utilisateur
                 WHERE p.id_post = :id_post"
            );
            $stmt->execute(['id_post' => $id_post, 'me' => $id_utilisateur]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (PDOException $e) {
            error_log('get_post : ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ajoute un post (statut 'public' par défaut, date remplie par MySQL).
     *
     * @return int|false id du nouveau post, ou false en cas d'erreur
     */
    public function addpost(int $id_utilisateur, string $contenu, string $type)
    {
        $contenu = trim($contenu);
        if ($contenu === '' || !in_array($type, self::TYPES, true)) {
            return false;
        }

        try {
            $pdo  = $this->db();
            $stmt = $pdo->prepare(
                "INSERT INTO posts (id_utilisateur, contenu, type)
                 VALUES (:id_utilisateur, :contenu, :type)"
            );
            $stmt->execute([
                'id_utilisateur' => $id_utilisateur,
                'contenu'        => $contenu,
                'type'           => $type,
            ]);
            return (int) $pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log('addpost : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Supprime un post. Seul son auteur peut le faire.
     * Les réponses et les réactions associées sont supprimées par ON DELETE CASCADE.
     */
    public function removepost(int $id_post, int $id_utilisateur): bool
    {
        try {
            $stmt = $this->db()->prepare(
                "DELETE FROM posts
                 WHERE id_post = :id_post AND id_utilisateur = :id_utilisateur"
            );
            $stmt->execute([
                'id_post'        => $id_post,
                'id_utilisateur' => $id_utilisateur,
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('removepost : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Modifie le contenu et le type d'un post. Seul son auteur peut le faire.
     */
    public function modifypost(int $id_post, int $id_utilisateur, string $contenu, string $type): bool
    {
        $contenu = trim($contenu);
        if ($contenu === '' || !in_array($type, self::TYPES, true)) {
            return false;
        }

        try {
            $pdo = $this->db();

            // Vérifie que le post existe et appartient bien à l'utilisateur
            $check = $pdo->prepare(
                "SELECT 1 FROM posts
                 WHERE id_post = :id_post AND id_utilisateur = :id_utilisateur"
            );
            $check->execute([
                'id_post'        => $id_post,
                'id_utilisateur' => $id_utilisateur,
            ]);
            if (!$check->fetchColumn()) {
                return false;
            }

            $stmt = $pdo->prepare(
                "UPDATE posts
                 SET contenu = :contenu, type = :type
                 WHERE id_post = :id_post AND id_utilisateur = :id_utilisateur"
            );
            return $stmt->execute([
                'contenu'        => $contenu,
                'type'           => $type,
                'id_post'        => $id_post,
                'id_utilisateur' => $id_utilisateur,
            ]);
        } catch (PDOException $e) {
            error_log('modifypost : ' . $e->getMessage());
            return false;
        }
    }
}
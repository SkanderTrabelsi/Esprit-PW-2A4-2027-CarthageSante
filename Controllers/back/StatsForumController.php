<?php
/**
 * controllers/back/StatsForumController.php
 * Métier BACK : statistiques du forum (meilleurs posts / meilleures réponses).
 *
 * Score = nombre de likes - nombre de dislikes.
 * LEFT JOIN : un post (ou une réponse) sans aucune réaction apparaît quand même, avec 0 / 0.
 *
 * Même style que les contrôleurs front : config::getConnexion().
 */
require_once __DIR__ . '/../../config.php';

class StatsForumController
{
    private function db(): PDO
    {
        return config::getConnexion();
    }

    /** Chiffres globaux du forum (pour les cartes en haut de la page). */
    public function totaux(): array
    {
        try {
            $stmt = $this->db()->query(
                "SELECT
                    (SELECT COUNT(*) FROM posts)         AS nb_posts,
                    (SELECT COUNT(*) FROM reponses_post) AS nb_reponses,
                    (SELECT COUNT(*) FROM reactions_post    WHERE type = 'like')
                  + (SELECT COUNT(*) FROM reactions_reponse WHERE type = 'like')    AS nb_likes,
                    (SELECT COUNT(*) FROM reactions_post    WHERE type = 'dislike')
                  + (SELECT COUNT(*) FROM reactions_reponse WHERE type = 'dislike') AS nb_dislikes"
            );
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('totaux : ' . $e->getMessage());
            return ['nb_posts' => 0, 'nb_reponses' => 0, 'nb_likes' => 0, 'nb_dislikes' => 0];
        }
    }

    /** Top des posts, classés par score (likes - dislikes) puis par nombre de likes. */
    public function meilleurs_posts(int $limite = 10): array
    {
        try {
            $stmt = $this->db()->prepare(
                "SELECT p.id_post, p.contenu, p.type, p.statut, p.date_publication,
                        u.nom, u.prenom,
                        COALESCE(SUM(r.type = 'like'), 0)    AS nb_likes,
                        COALESCE(SUM(r.type = 'dislike'), 0) AS nb_dislikes,
                        COALESCE(SUM(r.type = 'like'), 0)
                      - COALESCE(SUM(r.type = 'dislike'), 0) AS score
                 FROM posts p
                 JOIN utilisateurs u        ON u.id_utilisateur = p.id_utilisateur
                 LEFT JOIN reactions_post r ON r.id_post = p.id_post
                 GROUP BY p.id_post, p.contenu, p.type, p.statut, p.date_publication, u.nom, u.prenom
                 ORDER BY score DESC, nb_likes DESC, p.date_publication DESC
                 LIMIT :limite"
            );
            $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('meilleurs_posts : ' . $e->getMessage());
            return [];
        }
    }

    /** Top des réponses, avec le post auquel elles répondent. */
    public function meilleures_reponses(int $limite = 10): array
    {
        try {
            $stmt = $this->db()->prepare(
                "SELECT rp.id_reponse_post, rp.contenu, rp.date_reponse,
                        u.nom, u.prenom,
                        p.id_post, p.contenu AS contenu_post,
                        COALESCE(SUM(rr.type = 'like'), 0)    AS nb_likes,
                        COALESCE(SUM(rr.type = 'dislike'), 0) AS nb_dislikes,
                        COALESCE(SUM(rr.type = 'like'), 0)
                      - COALESCE(SUM(rr.type = 'dislike'), 0) AS score
                 FROM reponses_post rp
                 JOIN utilisateurs u ON u.id_utilisateur = rp.id_utilisateur
                 JOIN posts p        ON p.id_post = rp.id_post
                 LEFT JOIN reactions_reponse rr ON rr.id_reponse_post = rp.id_reponse_post
                 GROUP BY rp.id_reponse_post, rp.contenu, rp.date_reponse,
                          u.nom, u.prenom, p.id_post, p.contenu
                 ORDER BY score DESC, nb_likes DESC, rp.date_reponse DESC
                 LIMIT :limite"
            );
            $stmt->bindValue(':limite', max(1, $limite), PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('meilleures_reponses : ' . $e->getMessage());
            return [];
        }
    }
}
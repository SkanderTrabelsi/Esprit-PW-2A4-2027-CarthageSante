<?php
/**
 * controllers/back/PostAdminController.php
 * Modération du forum (back-office) : mêmes opérations que le front,
 * mais SANS restriction sur l'auteur, et sur tous les statuts.
 */
require_once __DIR__ . '/../../config/database.php';

class PostAdminController
{
    private const STATUTS = ['public', 'modere'];

    private PDO $db;

    public function __construct()
    {
        $this->db = config::getConnexion();
    }

    /** Tous les posts (publics et modérés), avec auteur et nombre de réponses. */
    public function liste_posts(): array
    {
        $stmt = $this->db->query(
            "SELECT p.id_post, p.id_utilisateur, p.contenu, p.type,
                    p.date_publication, p.statut,
                    u.nom, u.prenom,
                    (SELECT COUNT(*) FROM reponses_post r
                      WHERE r.id_post = p.id_post) AS nb_reponses
               FROM posts p
               JOIN utilisateurs u ON u.id_utilisateur = p.id_utilisateur
              ORDER BY p.date_publication DESC"
        );
        return $stmt->fetchAll();
    }

    /** Réponses d'un post (pour modération). */
    public function liste_reponses(int $id_post): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.id_reponse_post, r.id_post, r.contenu, r.date_reponse,
                    u.nom, u.prenom
               FROM reponses_post r
               JOIN utilisateurs u ON u.id_utilisateur = r.id_utilisateur
              WHERE r.id_post = :id
              ORDER BY r.date_reponse ASC"
        );
        $stmt->execute([':id' => $id_post]);
        return $stmt->fetchAll();
    }

    /** Passe un post en 'public' ou 'modere'. */
    public function modifystatut(int $id_post, string $statut): bool
    {
        if (!in_array($statut, self::STATUTS, true)) {
            throw new InvalidArgumentException("Statut invalide.");
        }
        $stmt = $this->db->prepare("UPDATE posts SET statut = :s WHERE id_post = :id");
        $stmt->execute([':s' => $statut, ':id' => $id_post]);
        return $stmt->rowCount() > 0;
    }

    /** Supprime n'importe quel post (ses réponses partent avec : ON DELETE CASCADE). */
    public function removepost(int $id_post): bool
    {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id_post = :id");
        $stmt->execute([':id' => $id_post]);
        return $stmt->rowCount() > 0;
    }

    /** Supprime n'importe quelle réponse. */
    public function removereponse(int $id_reponse_post): bool
    {
        $stmt = $this->db->prepare("DELETE FROM reponses_post WHERE id_reponse_post = :id");
        $stmt->execute([':id' => $id_reponse_post]);
        return $stmt->rowCount() > 0;
    }
}
<?php
/**
 * controllers/front/ReactionController.php
 * Métier FRONT : like / dislike sur les posts et sur les réponses.
 *
 * Règle : un utilisateur a AU PLUS une réaction par post (ou par réponse).
 *   - il clique sur 👍 alors qu'il n'avait rien      → like ajouté
 *   - il clique sur 👍 alors qu'il avait déjà 👍     → like retiré
 *   - il clique sur 👎 alors qu'il avait 👍           → passe de like à dislike
 */
require_once __DIR__ . '/../../config/database.php';

class ReactionController
{
    private const TYPES = ['like', 'dislike'];

    private PDO $db;

    public function __construct()
    {
        $this->db = config::getConnexion();
    }

    /** Like / dislike sur un post. Retourne 'ajoutee', 'changee' ou 'retiree'. */
    public function reagirpost(int $id_post, int $id_utilisateur, string $type): string
    {
        $check = $this->db->prepare(
            "SELECT 1 FROM posts WHERE id_post = :id AND statut = 'public'"
        );
        $check->execute([':id' => $id_post]);
        if (!$check->fetchColumn()) {
            throw new InvalidArgumentException("Ce post n'existe pas ou n'est plus accessible.");
        }
        return $this->reagir('reactions_post', 'id_post', $id_post, $id_utilisateur, $type);
    }

    /** Like / dislike sur une réponse. Retourne 'ajoutee', 'changee' ou 'retiree'. */
    public function reagirreponse(int $id_reponse_post, int $id_utilisateur, string $type): string
    {
        $check = $this->db->prepare(
            "SELECT 1
               FROM reponses_post r
               JOIN posts p ON p.id_post = r.id_post
              WHERE r.id_reponse_post = :id AND p.statut = 'public'"
        );
        $check->execute([':id' => $id_reponse_post]);
        if (!$check->fetchColumn()) {
            throw new InvalidArgumentException("Cette réponse n'existe pas ou n'est plus accessible.");
        }
        return $this->reagir('reactions_reponse', 'id_reponse_post', $id_reponse_post, $id_utilisateur, $type);
    }

    /**
     * Logique commune. $table et $colonne viennent TOUJOURS du code ci-dessus
     * (jamais de l'utilisateur), donc on peut les mettre dans le SQL.
     */
    private function reagir(string $table, string $colonne, int $idCible, int $idUtilisateur, string $type): string
    {
        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException("Réaction invalide : 'like' ou 'dislike' attendu.");
        }

        $sel = $this->db->prepare(
            "SELECT type FROM $table WHERE $colonne = :c AND id_utilisateur = :u"
        );
        $sel->execute([':c' => $idCible, ':u' => $idUtilisateur]);
        $existante = $sel->fetchColumn();

        if ($existante === false) {
            $ins = $this->db->prepare(
                "INSERT INTO $table ($colonne, id_utilisateur, type, date_reaction)
                 VALUES (:c, :u, :t, NOW())"
            );
            $ins->execute([':c' => $idCible, ':u' => $idUtilisateur, ':t' => $type]);
            return 'ajoutee';
        }

        if ($existante === $type) {
            $del = $this->db->prepare(
                "DELETE FROM $table WHERE $colonne = :c AND id_utilisateur = :u"
            );
            $del->execute([':c' => $idCible, ':u' => $idUtilisateur]);
            return 'retiree';
        }

        $upd = $this->db->prepare(
            "UPDATE $table SET type = :t, date_reaction = NOW()
              WHERE $colonne = :c AND id_utilisateur = :u"
        );
        $upd->execute([':t' => $type, ':c' => $idCible, ':u' => $idUtilisateur]);
        return 'changee';
    }
}
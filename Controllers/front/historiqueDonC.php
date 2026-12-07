<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/campagneDonC.php';
require_once __DIR__ . '/inscriptionDonC.php';

// historique (toutes les campagnes et toutes les inscriptions, meme expirees / annulees) + statistiques
class historiqueDonC{

    // etat "reel" d'une campagne : code => [libelle, couleur bootstrap]
    public static array $etats = [
        'prevue'   => ['Prévue', 'primary'],
        'en_cours' => ['En cours', 'success'],
        'terminee' => ['Terminée', 'secondary'],
        'expiree'  => ['Expirée', 'dark'],
        'annulee'  => ['Annulée', 'danger']
    ];

    private function aujourdhui(): string{
        return (new DateTime('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
    }

    // "expiree" = la date est passee mais l'admin n'a pas passe la campagne en "terminee"
    public function etatCampagne(array $c): string{
        if ($c['statut'] === 'annulee' || $c['statut'] === 'terminee') {
            return $c['statut'];
        }
        if ($c['date_campagne'] < $this->aujourdhui()) {
            return 'expiree';
        }
        return $c['statut'];
    }

    // villes (filtréé) elemine les doublonss (distinct) selon l'odre alph crois
    public function listeVilles(): array{
        $db = config::getConnexion();
        try{
            return $db->query("SELECT DISTINCT TRIM(ville) AS ville FROM campagnes_don ORDER BY ville")->fetchAll(PDO::FETCH_COLUMN);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // campagnes (filtre)
    public function listeCampagnesSimple(): array{
        $db = config::getConnexion();
        try{
            return $db->query("SELECT id_campagne, titre, date_campagne FROM campagnes_don ORDER BY date_campagne DESC")->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // toutes les campagnes (debut / fin / etat) avec le detail des inscriptions
    public function historiqueCampagnes(string $ville = '', string $etat = ''): array{
        $db = config::getConnexion();
        try{
            $sql = "SELECT c.*,
                        COUNT(i.id_inscription) AS nb_total,
                        COALESCE(SUM(i.statut = 'en_attente'), 0) AS nb_attente,
                        COALESCE(SUM(i.statut = 'confirmee'), 0)  AS nb_confirmees,
                        COALESCE(SUM(i.statut = 'effectuee'), 0)  AS nb_effectuees,
                        COALESCE(SUM(i.statut = 'annulee'), 0)    AS nb_annulees
                    FROM campagnes_don c
                    LEFT JOIN inscriptions_don i ON i.id_campagne = c.id_campagne";
            $params = [];
            if ($ville !== '') {
                $sql .= " WHERE TRIM(c.ville) = :v";
                $params[":v"] = $ville;
            }
            $sql .= " GROUP BY c.id_campagne ORDER BY c.date_campagne DESC, c.heure_debut DESC";
            $req = $db->prepare($sql);
            $req->execute($params);

            $res = [];
            foreach ($req->fetchAll() as $c) {
                $c['etat'] = $this->etatCampagne($c);
                if ($etat === '' || $c['etat'] === $etat) {
                    $res[] = $c;
                }
            }
            return $res;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // toutes les inscriptions (tous statuts) avec le donneur et la campagne
    // filtres : statut, id_campagne, ville, q (nom / prenom / email)
    public function historiqueInscriptions(array $f = []): array{
        $db = config::getConnexion();
        try{
            $where = [];
            $params = [];
            if (!empty($f['statut'])) {
                $where[] = "i.statut = :s";
                $params[":s"] = $f['statut'];
            }
            if (!empty($f['id_campagne'])) {
                $where[] = "i.id_campagne = :idc";
                $params[":idc"] = (int) $f['id_campagne'];
            }
            if (!empty($f['ville'])) {
                $where[] = "TRIM(c.ville) = :v";
                $params[":v"] = $f['ville'];
            }
            if (!empty($f['q'])) {
                // un nom de parametre par usage (prepare natif)
                $where[] = "(u.nom LIKE :q1 OR u.prenom LIKE :q2 OR u.email LIKE :q3)";
                $like = '%' . $f['q'] . '%';
                $params[":q1"] = $like;
                $params[":q2"] = $like;
                $params[":q3"] = $like;
            }

            $sql = "SELECT i.*, u.nom, u.prenom, u.email, u.telephone,
                           c.titre, c.ville, c.lieu, c.date_campagne, c.heure_debut, c.heure_fin
                    FROM inscriptions_don i
                    JOIN utilisateurs u ON u.id_utilisateur = i.id_utilisateur
                    JOIN campagnes_don c ON c.id_campagne = i.id_campagne";
            if ($where) {
                $sql .= " WHERE " . implode(" AND ", $where);
            }
            $sql .= " ORDER BY i.date_inscription DESC, i.id_inscription DESC";
            $req = $db->prepare($sql);
            $req->execute($params);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // statistiques : les inscriptions annulees ne comptent pas comme "inscrits"
    public function statistiques(): array{
        $db = config::getConnexion();
        try{
            $totaux = $db->query("SELECT
                    (SELECT COUNT(*) FROM campagnes_don) AS nb_campagnes,
                    COUNT(*) AS nb_inscriptions,
                    COALESCE(SUM(statut = 'annulee'), 0) AS nb_annulees,
                    COALESCE(SUM(statut = 'effectuee'), 0) AS nb_effectuees,
                    COUNT(DISTINCT id_utilisateur) AS nb_donneurs
                FROM inscriptions_don")->fetch();

            // une ligne par ville : nb de campagnes et d'inscrits
            $villes = $db->query("SELECT TRIM(c.ville) AS ville,
                        COUNT(DISTINCT c.id_campagne) AS nb_campagnes,
                        COALESCE(SUM(i.statut <> 'annulee'), 0) AS nb_inscrits
                    FROM campagnes_don c
                    LEFT JOIN inscriptions_don i ON i.id_campagne = c.id_campagne
                    GROUP BY TRIM(c.ville)")->fetchAll();

            // une ligne par campagne
            $campagnes = $db->query("SELECT c.id_campagne, c.titre, c.ville, c.date_campagne, c.nb_places,
                        COALESCE(SUM(i.statut <> 'annulee'), 0) AS nb_inscrits
                    FROM campagnes_don c
                    LEFT JOIN inscriptions_don i ON i.id_campagne = c.id_campagne
                    GROUP BY c.id_campagne")->fetchAll();
            foreach ($campagnes as &$c) {
                $c['taux'] = ((int) $c['nb_places'] > 0) ? round($c['nb_inscrits'] / $c['nb_places'] * 100) : 0;
            }
            unset($c);

            $statuts = $db->query("SELECT statut, COUNT(*) AS n FROM inscriptions_don GROUP BY statut")->fetchAll(PDO::FETCH_KEY_PAIR);
            $types = $db->query("SELECT type_don, COUNT(*) AS n FROM inscriptions_don
                                 WHERE statut <> 'annulee' GROUP BY type_don ORDER BY n DESC")->fetchAll(PDO::FETCH_KEY_PAIR);

            return [
                'totaux'    => $totaux,
                'villes'    => $villes,
                'campagnes' => $campagnes,
                'statuts'   => $statuts,
                'types'     => $types
            ];
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // trie un tableau de lignes par une colonne (decroissant), puis par une seconde
    public static function classer(array $lignes, string $colonne, string $then = ''): array{
        usort($lignes, function ($a, $b) use ($colonne, $then) {
            $r = $b[$colonne] <=> $a[$colonne];
            if ($r === 0 && $then !== '') {
                $r = $b[$then] <=> $a[$then];
            }
            return $r;
        });
        return $lignes;
    }
}
?>

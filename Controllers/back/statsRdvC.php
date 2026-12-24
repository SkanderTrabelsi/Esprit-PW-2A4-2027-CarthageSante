<?php
require_once __DIR__ . '/../../db.php';

// ============ CONTROLLER (Back Office) : statistiques et anomalies des rendez-vous ============
// Que des SELECT : cette classe ne modifie rien.
class statsRdvC{

    // ---------- METIER 9 : totaux par statut + taux d'annulation ----------
    public function totaux(): array{
        $db = config::getConnexion();
        try{
            $t = ['total' => 0, 'en_attente' => 0, 'confirme' => 0, 'annule' => 0, 'termine' => 0, 'taux_annulation' => 0];
            $req = $db->query("SELECT statut, COUNT(*) AS nb FROM rendez_vous GROUP BY statut");
            foreach ($req->fetchAll() as $l) {
                $t[$l['statut']] = (int) $l['nb'];
                $t['total'] += (int) $l['nb'];
            }
            // taux d'annulation = annules / total (en %)
            $t['taux_annulation'] = $t['total'] > 0 ? round(100 * $t['annule'] / $t['total'], 1) : 0;
            return $t;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- METIER 9 : nombre de rdv par mois (les $nb derniers mois, mois vides = 0) ----------
    public function parMois(int $nb = 6): array{
        $db = config::getConnexion();
        try{
            $debut = date('Y-m-01 00:00:00', strtotime('first day of -' . ($nb - 1) . ' month'));
            $req = $db->prepare("SELECT DATE_FORMAT(date_rendez_vous, '%Y-%m') AS mois, COUNT(*) AS nb
                                 FROM rendez_vous
                                 WHERE date_rendez_vous >= :debut
                                 GROUP BY mois");
            $req->execute([":debut" => $debut]);
            $trouves = [];
            foreach ($req->fetchAll() as $l) {
                $trouves[$l['mois']] = (int) $l['nb'];
            }
            // on remplit tous les mois, meme ceux sans rdv
            $res = [];
            for ($i = $nb - 1; $i >= 0; $i--) {
                $cle = date('Y-m', strtotime('first day of -' . $i . ' month'));
                $res[$cle] = $trouves[$cle] ?? 0;
            }
            return $res;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- METIER 9 : les medecins les plus demandes ----------
    public function topMedecins(int $limite = 5): array{
        $db = config::getConnexion();
        try{
            $req = $db->query("SELECT u.nom, u.prenom, m.specialite, COUNT(*) AS nb
                               FROM rendez_vous rv
                               JOIN medecins m ON rv.id_medecin = m.id_medecin
                               JOIN utilisateurs u ON m.id_utilisateur = u.id_utilisateur
                               GROUP BY m.id_medecin, u.nom, u.prenom, m.specialite
                               ORDER BY nb DESC
                               LIMIT " . (int) $limite);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- METIER 10 : taux de rdv manques par medecin ----------
    // manques = rdv en attente dont la date est passee (encore dans la table) + rdv manques deja supprimes (journal)
    // total = rdv actuellement dans la table + rdv manques deja supprimes
    public function tauxManquesParMedecin(): array{
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT u.nom, u.prenom, m.specialite,
                    (SELECT COUNT(*) FROM rendez_vous rv WHERE rv.id_medecin = m.id_medecin) AS nb_table,
                    (SELECT COUNT(*) FROM rendez_vous rv WHERE rv.id_medecin = m.id_medecin
                         AND rv.statut = 'en_attente' AND rv.date_rendez_vous < :maintenant) AS nb_expires,
                    (SELECT COUNT(*) FROM rdv_historique h WHERE h.id_medecin = m.id_medecin
                         AND h.nouveau_statut = 'manque') AS nb_supprimes
                 FROM medecins m
                 JOIN utilisateurs u ON m.id_utilisateur = u.id_utilisateur
                 ORDER BY u.nom");
            $req->execute([":maintenant" => date('Y-m-d H:i:s')]);

            $res = [];
            foreach ($req->fetchAll() as $l) {
                $total = (int) $l['nb_table'] + (int) $l['nb_supprimes'];
                $manques = (int) $l['nb_expires'] + (int) $l['nb_supprimes'];
                if ($total > 0) {
                    $l['total'] = $total;
                    $l['manques'] = $manques;
                    $l['taux'] = round(100 * $manques / $total, 1);
                    $res[] = $l;
                }
            }
            // les taux les plus eleves d'abord
            usort($res, fn($a, $b) => $b['taux'] <=> $a['taux']);
            return $res;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ================= METIER 15 : anomalies =================

    // rdv en ligne confirme ou termine, mais sans consultation (pas de lien Jitsi)
    public function enLigneSansConsultation(): array{
        return $this->anomalie("rv.type_rendez_vous = 'en_ligne' AND rv.statut IN ('confirme', 'termine')
                                AND NOT EXISTS (SELECT 1 FROM consultations_en_ligne c WHERE c.id_rendez_vous = rv.id_rendez_vous)", []);
    }

    // rdv termine sans ordonnance
    public function terminesSansOrdonnance(): array{
        return $this->anomalie("rv.statut = 'termine'
                                AND NOT EXISTS (SELECT 1 FROM ordonnances o WHERE o.id_rendez_vous = rv.id_rendez_vous)", []);
    }

    // demande en attente depuis plus de 48 h, et dont la date n'est pas encore passee
    public function enAttenteIgnorees(): array{
        return $this->anomalie("rv.statut = 'en_attente' AND rv.date_creation < :limite AND rv.date_rendez_vous >= :maintenant",
            [":limite" => date('Y-m-d H:i:s', time() - 48 * 3600), ":maintenant" => date('Y-m-d H:i:s')]);
    }

    // requete commune : la condition change, les jointures sont les memes
    private function anomalie(string $condition, array $params): array{
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT rv.id_rendez_vous, rv.date_rendez_vous, rv.statut, rv.type_rendez_vous,
                                        up.nom AS patient_nom, up.prenom AS patient_prenom,
                                        um.nom AS medecin_nom, um.prenom AS medecin_prenom
                                 FROM rendez_vous rv
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 WHERE $condition
                                 ORDER BY rv.date_rendez_vous DESC
                                 LIMIT 50");
            $req->execute($params);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
}
?>
<?php
require_once __DIR__ . '/../../db.php';

class statPharmacieC{
    public function donnees($idPharmacie){
        $db = config::getConnexion();
        $params = [":idp" => $idPharmacie];

        //Résumé des réservations
            $req = $db->prepare("SELECT COUNT(*) AS total,
                    SUM(statut = 'en_attente') AS en_attente,
                    SUM(statut = 'retiree') AS retirees,
                    SUM(CASE WHEN statut = 'retiree' THEN quantite * prix_unitaire ELSE 0 END) AS ca
                FROM reservations
                WHERE id_pharmacie = :idp
            ");
            $req->execute($params);
            $resumeRes = $req->fetch();

            $total      = (int) ($resumeRes['total'] ?? 0);
            $enAttente  = (int) ($resumeRes['en_attente'] ?? 0);
            $retirees   = (int) ($resumeRes['retirees'] ?? 0);
            $ca         = (float) ($resumeRes['ca'] ?? 0);

        //Résumé du stock
            $req = $db->prepare("SELECT COUNT(*) AS nb, SUM(quantite <= 5) AS faibles
                FROM stocks WHERE id_pharmacie = :idp
            ");
            $req->execute($params);
            $resumeStock = $req->fetch();

            $nb_stock      = (int) ($resumeStock['nb'] ?? 0);
            $nb_faibles  = (int) ($resumeStock['faibles'] ?? 0);

        //Réservations par statut
            $req = $db->prepare("SELECT statut, COUNT(*) AS nb FROM reservations
                WHERE id_pharmacie = :idp GROUP BY statut
            ");
            $req->execute($params);
            $lignesStatuts = $req->fetchAll();

            $brutStatuts = [];
            foreach ($lignesStatuts as $ligne) {
                $brutStatuts[$ligne['statut']] = (int) $ligne['nb'];
            }

            $ordre = [
                'en_attente' => 'En attente',
                'confirmee'  => 'Confirmées',
                'refusee'    => 'Refusées',
                'retiree'    => 'Retirées',
                'annulee'    => 'Annulées',
            ];

            $statutsLabels = [];
            $statutsValeurs = [];
            foreach ($ordre as $cle => $libelle) {
                $statutsLabels[]  = $libelle;
                $statutsValeurs[] = (int) ($brutStatuts[$cle] ?? 0);
            }

        //Réservations par jour
            $req = $db->prepare("SELECT DATE(date_creation) AS jour, COUNT(*) AS nb
                FROM reservations
                WHERE id_pharmacie = :idp AND date_creation >= CURDATE() - INTERVAL 13 DAY
                GROUP BY DATE(date_creation)
            ");
            $req->execute($params);
            $lignesJours = $req->fetchAll();

            $brutJours = [];
            foreach ($lignesJours as $ligne) {
                $brutJours[$ligne['jour']] = (int) $ligne['nb'];
            }

            $joursLabels = [];
            $joursValeurs = [];
            for ($i = 13; $i >= 0; $i--) {
                $jour = date('Y-m-d', strtotime("-{$i} day"));
                $joursLabels[]  = date('d/m', strtotime($jour));
                $joursValeurs[] = (int) ($brutJours[$jour] ?? 0);
            }  
        
        //Top médicaments
            $req = $db->prepare("SELECT m.nom, SUM(r.quantite) AS total
                FROM reservations r
                INNER JOIN medicaments m ON r.id_medicament = m.id_medicament
                WHERE r.id_pharmacie = :idp
                GROUP BY m.id_medicament, m.nom
                ORDER BY total DESC
                LIMIT 5
            ");
            $req->execute($params);
            $lignesTop = $req->fetchAll();

            $topLabels = [];
            $topValeurs = [];
            foreach ($lignesTop as $ligne) {
                $topLabels[]  = $ligne['nom'];
                $topValeurs[] = (int) $ligne['total'];
            }

        //resultat 
        return [
            'total'      => $total,
            'en_attente' => $enAttente,
            'retirees'   => $retirees,
            'ca'         => $ca,
            'nb_stock'   => $nb_stock,
            'nb_faibles' => $nb_faibles,
            'statuts'    => ['labels' => $statutsLabels, 'valeurs' => $statutsValeurs],
            'jours'      => ['labels' => $joursLabels,   'valeurs' => $joursValeurs],
            'top'        => ['labels' => $topLabels,     'valeurs' => $topValeurs],
        ];
    }

}
?>
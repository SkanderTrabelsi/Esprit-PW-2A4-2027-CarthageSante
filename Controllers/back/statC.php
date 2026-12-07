<?php
class statC{

    /** Connexion utilisée pour les statistiques des nouveaux modules. */
    private function dbModules(): PDO
    {
        require_once __DIR__ . '/../../db.php';
        return config::getConnexion();
    }

    public function problemesFrequents(): array
    {
        return $this->dbModules()->query(
            "SELECT sujet AS libelle, COUNT(*) AS total
             FROM reclamations GROUP BY sujet ORDER BY total DESC LIMIT 10"
        )->fetchAll();
    }

    public function typesUrgences(): array
    {
        return $this->dbModules()->query(
            "SELECT type_urgence AS libelle, COUNT(*) AS total
             FROM alertes_urgence GROUP BY type_urgence ORDER BY total DESC"
        )->fetchAll();
    }

    public function reclamationsParCategorie(): array
    {
        return $this->dbModules()->query(
            "SELECT categorie AS libelle, COUNT(*) AS total
             FROM reclamations GROUP BY categorie ORDER BY total DESC"
        )->fetchAll();
    }

    public function courbesModules(int $jours = 30): array
    {
        $jours = max(7, min(90, $jours));
        $db = $this->dbModules();
        $labels = [];
        $debut = (new DateTimeImmutable('today'))
            ->modify('-' . ($jours - 1) . ' days')->format('Y-m-d 00:00:00');

        $requêtes = [
            'urgences' => "SELECT DATE(date_creation) AS jour, COUNT(*) AS total
                           FROM alertes_urgence WHERE date_creation >= :debut
                           GROUP BY DATE(date_creation)",
            'equipements' => "SELECT DATE(a.date_creation) AS jour, COUNT(*) AS total
                              FROM equipements_urgence e
                              JOIN alertes_urgence a ON a.id_alerte = e.id_alerte
                              WHERE a.date_creation >= :debut
                              GROUP BY DATE(a.date_creation)",
            'reclamations' => "SELECT DATE(date_reclamation) AS jour, COUNT(*) AS total
                               FROM reclamations WHERE date_reclamation >= :debut
                               GROUP BY DATE(date_reclamation)"
        ];

        $maps = [];
        foreach ($requêtes as $type => $sql) {
            $q = $db->prepare($sql);
            $q->execute([':debut' => $debut]);
            $maps[$type] = [];
            foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
                $maps[$type][$ligne['jour']] = (int) $ligne['total'];
            }
        }

        $series = ['urgences' => [], 'equipements' => [], 'reclamations' => []];
        for ($i = $jours - 1; $i >= 0; $i--) {
            $date = (new DateTimeImmutable('today'))->modify("-{$i} days");
            $jour = $date->format('Y-m-d');
            $labels[] = $date->format('d/m');
            foreach ($series as $type => $_) {
                $series[$type][] = $maps[$type][$jour] ?? 0;
            }
        }

        return ['labels' => $labels] + $series;
    }

    // te5ou liste mta les utilisateurs w les criteres, traja3 ken eli yelzmou
    public function filtrer($liste, $role = '', $statut = '', $periode = ''){
        //lundi hata lel dimanche mta el semaine eli ahna fiha
        $debutS = (new DateTimeImmutable('monday this week'))->setTime(0, 0, 0);
        $finS   = (new DateTimeImmutable('sunday this week'))->setTime(23, 59, 59);

        $resultat = [];
        foreach($liste as $u){
            //ken el role matlob mouch kif el role mta user, n3adiw lel user eli ba3dou
            if($role !== '' && $u['role'] !== $role){
                continue;
            }
            if($statut !== '' && $u['statut'] !== $statut){
                continue;
            }
            if($periode === 'semaine'){
                //nconvertiw date cration mta el compte lel format eli hachetna bih
                $date = new DateTimeImmutable($u['date_creation']);
                if($date < $debutS || $date > $finS){
                    continue;
                }
            }
            //ken el user hedha fih les 3 critere nzidoh fel res 
            $resultat[] = $u;
        }
        return $resultat;
    }
}
?>
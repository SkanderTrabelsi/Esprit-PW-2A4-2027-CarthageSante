<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/inscriptionDonC.php';
require_once __DIR__ . '/mailC.php';

// QR code + emails (confirmation / rappel) du module don de sang
// utilise mailC (PHPMailer de Views/assets/lib) et les cles MAIL_* du .env
class donNotifC{

    // ---------- URLs ----------

    // adresse du site : cle APP_URL du .env, sinon deduite de la requete (inutile en ligne de commande)
    private function baseUrl(): string{
        $app = trim((string) config::env('APP_URL'));
        if ($app !== '') {
            return rtrim($app, '/');
        }
        $host = $_SERVER['HTTP_HOST'] ?? '';
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $pos = strpos($script, '/Views/');
        if ($host === '' || $pos === false) {
            return '';
        }
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $chemin = implode('/', array_map('rawurlencode', explode('/', substr($script, 0, $pos))));
        return ($https ? 'https://' : 'http://') . $host . $chemin;
    }

    public function urlMonQr(int $id): string{
        $b = $this->baseUrl();
        return $b === '' ? '' : $b . '/Views/front/mon_qr.php?id=' . $id;
    }

    // contenu du QR code : lien vers la page de verification (admin), sinon le jeton seul
    // (aucune donnee personnelle dans le QR : elles s'affichent apres lecture, reservees a l'admin)
    public function contenuQr(string $token): string{
        $b = $this->baseUrl();
        return $b === '' ? $token : $b . '/Views/back/verif_qr.php?t=' . $token;
    }

    // ---------- LECTURE ----------

    private function requete(string $where, array $params, bool $plusieurs = false){
        $db = config::getConnexion();
        $req = $db->prepare("SELECT i.*, u.nom, u.prenom, u.email, u.telephone, c.titre, c.ville, c.lieu
            FROM inscriptions_don i
            JOIN utilisateurs u ON u.id_utilisateur = i.id_utilisateur
            JOIN campagnes_don c ON c.id_campagne = i.id_campagne
            WHERE " . $where);
        $req->execute($params);
        return $plusieurs ? $req->fetchAll() : $req->fetch();
    }

    public function detail(int $id){
        try{
            return $this->requete("i.id_inscription = :id", [":id" => $id]);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // une inscription de l'utilisateur connecte (page "mon QR")
    public function inscriptionUtilisateur(int $id, int $idUser){
        try{
            return $this->requete("i.id_inscription = :id AND i.id_utilisateur = :u", [":id" => $id, ":u" => $idUser]);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // inscription retrouvee grace au jeton du QR (page de verification admin)
    public function inscriptionParToken(string $token){
        $token = strtolower(trim($token));
        if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
            return false;
        }
        try{
            return $this->requete("i.token_qr = :t", [":t" => $token]);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- ACTIONS ----------

    // appelee par inscriptionDonC quand l'admin confirme une inscription :
    // creation du jeton du QR code puis email de confirmation
    public function apresConfirmation(int $id): bool{
        $ok = false;
        try{
            $db = config::getConnexion();
            $req = $db->prepare("SELECT token_qr FROM inscriptions_don WHERE id_inscription = :id");
            $req->execute([":id" => $id]);
            $token = $req->fetchColumn();
            if (!$token) {
                $token = bin2hex(random_bytes(16));
            }
            $req = $db->prepare("UPDATE inscriptions_don
                SET token_qr = :t, date_confirmation = NOW(), rappel_envoye = 0
                WHERE id_inscription = :id");
            $req->execute([":t" => $token, ":id" => $id]);

            $r = $this->detail($id);
            $ok = $r ? $this->envoyerConfirmation($r) : false;
        }catch(Throwable $e){
            error_log("[don_sang] confirmation : " . $e->getMessage());
        }
        // message pour l'admin (affiche par liste_inscriptions_don.php)
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['don_mail'] = $ok ? 'ok' : 'echec';
        }
        return $ok;
    }

    // le donneur s'est presente : confirmee -> effectuee
    public function marquerEffectuee(int $id): bool{
        try{
            $db = config::getConnexion();
            $req = $db->prepare("UPDATE inscriptions_don SET statut = 'effectuee'
                WHERE id_inscription = :id AND statut = 'confirmee'");
            $req->execute([":id" => $id]);
            return $req->rowCount() > 0;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // confirmees dont le rendez-vous est aujourd'hui ou demain, sans rappel deja envoye
    public function inscriptionsARappeler(): array{
        try{
            $tz = new DateTimeZone('Africa/Tunis');
            return $this->requete(
                "i.statut = 'confirmee' AND i.rappel_envoye = 0 AND i.token_qr IS NOT NULL
                 AND c.statut <> 'annulee' AND i.date_rdv BETWEEN :a AND :b",
                [":a" => (new DateTime('today', $tz))->format('Y-m-d'),
                 ":b" => (new DateTime('tomorrow', $tz))->format('Y-m-d')],
                true
            );
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    public function marquerRappelEnvoye(int $id): void{
        try{
            $db = config::getConnexion();
            $req = $db->prepare("UPDATE inscriptions_don SET rappel_envoye = 1 WHERE id_inscription = :id");
            $req->execute([":id" => $id]);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- EMAILS ----------

    private function e($s): string{
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }

    private function gabarit(string $titre, string $intro, array $r): string{
        $type = inscriptionDonC::$types[$r['type_don']] ?? $r['type_don'];
        $nature = inscriptionDonC::$natures[$r['nature_don']] ?? $r['nature_don'];
        $lignes = [
            'Campagne' => $r['titre'],
            'Lieu'     => $r['lieu'] . ', ' . $r['ville'],
            'Date'     => date('d/m/Y', strtotime($r['date_rdv'])),
            'Heure'    => substr($r['heure_rdv'], 0, 5),
            'Don'      => $type . ' (' . $nature . ')',
            'Donneur'  => trim($r['prenom'] . ' ' . $r['nom'])
        ];
        $tableau = '';
        foreach ($lignes as $k => $v) {
            $tableau .= '<tr><td style="padding:6px 12px;color:#666">' . $this->e($k) . '</td>'
                      . '<td style="padding:6px 12px"><strong>' . $this->e($v) . '</strong></td></tr>';
        }

        $lien = $this->urlMonQr((int) $r['id_inscription']);
        $bouton = ($lien !== '')
            ? '<p style="text-align:center;margin:22px 0"><a href="' . $this->e($lien) . '" style="background:#c0392b;color:#fff;'
              . 'padding:12px 22px;border-radius:6px;text-decoration:none;font-weight:bold">Voir mon QR code</a></p>'
            : '';

        return '<div style="font-family:Arial,Helvetica,sans-serif;max-width:560px;margin:auto;color:#222">'
            . '<h2 style="color:#c0392b;margin-bottom:4px">' . $this->e($titre) . '</h2>'
            . '<p>Bonjour ' . $this->e($r['prenom']) . ',</p>'
            . '<p>' . $intro . '</p>'
            . '<table style="border-collapse:collapse;background:#f8f8f8;width:100%">' . $tableau . '</table>'
            . $bouton
            . '<p style="text-align:center;font-size:13px;color:#666">Code de l\'inscription : '
            . '<span style="font-family:monospace">' . $this->e($r['token_qr']) . '</span></p>'
            . '<p>Présentez votre QR code (depuis votre espace, rubrique « Mes inscriptions ») à l\'accueil de la campagne, avec une pièce d\'identité.</p>'
            . '<p style="font-size:13px;color:#666">En cas d\'empêchement, annulez votre inscription depuis votre espace pour libérer la place.</p>'
            . '<p style="font-size:12px;color:#999">Carthage Santé</p>'
            . '</div>';
    }

    public function envoyerConfirmation(array $r): bool{
        if (empty($r['email'])) {
            return false;
        }
        $html = $this->gabarit(
            'Inscription confirmée',
            'Bonne nouvelle : votre inscription au don de sang est <strong>confirmée</strong>. Votre QR code personnel est disponible dans votre espace.',
            $r
        );
        return (new mailC())->envoyer($r['email'], 'Inscription confirmée - ' . $r['titre'], $html);
    }

    public function envoyerRappel(array $r): bool{
        if (empty($r['email'])) {
            return false;
        }
        $html = $this->gabarit(
            'Rappel : votre don de sang',
            'Petit rappel : votre rendez-vous de don de sang a lieu <strong>le ' . $this->e(date('d/m/Y', strtotime($r['date_rdv'])))
                . ' à ' . $this->e(substr($r['heure_rdv'], 0, 5)) . '</strong>. Pensez à bien manger et à bien vous hydrater avant de venir.',
            $r
        );
        return (new mailC())->envoyer($r['email'], 'Rappel : don de sang le ' . date('d/m/Y', strtotime($r['date_rdv'])), $html);
    }
}
?>

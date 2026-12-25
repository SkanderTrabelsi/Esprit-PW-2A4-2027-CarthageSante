<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/utilisateurC.php';
require_once __DIR__ . '/mailC.php';

class a2fC{

    //petite fonction pour executer une requete
    private function executer($sql, $params){
        $db = config::getConnexion();
        try{
            $req = $db->prepare($sql);
            $req->execute($params);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ============ GOOGLE AUTHENTICATOR (TOTP) ============

    //cle secrete (32 caracteres en base32)
    public function genererSecret(){
        return $this->base32Encode(random_bytes(20));
    }

    //texte du QR code que l'application va lire
    public function uriTotp($email, $secret){
        return 'otpauth://totp/' . rawurlencode('Carthage Santé') . ':' . rawurlencode($email)
            . '?secret=' . $secret . '&issuer=' . rawurlencode('Carthage Santé');
    }

    //verifie le code a 6 chiffres (on accepte 30s avant et 30s apres)
    public function verifierTotp($secret, $code){
        $cle = 'totp_' . ($_SESSION['a2f_user_id'] ?? 'profil');
        if ($this->limite2FA($cle, 'verifier')) {
            return false;
        }


        $code = preg_replace('/\s+/', '', (string) $code);
        if (!preg_match('/^\d{6}$/', $code)) {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        $maintenant = time();
        for ($decalage = -1; $decalage <= 1; $decalage++) {
            if (hash_equals($this->codeTotp($secret, $maintenant + $decalage * 30), $code)) {
                $this->limite2FA($cle, 'reset');
                return true;
            }
        }
        $this->limite2FA($cle, 'echec');
        return false;
    }

    //calcul du code (norme RFC 6238)
    private function codeTotp($secret, $instant){
        $compteur = intdiv($instant, 30);
        $cle = $this->base32Decode($secret);
        $message = pack('N2', 0, $compteur);
        $hash = hash_hmac('sha1', $message, $cle, true);
        $offset = ord($hash[19]) & 0x0F;
        $valeur = ((ord($hash[$offset]) & 0x7F) << 24)
                | ((ord($hash[$offset + 1]) & 0xFF) << 16)
                | ((ord($hash[$offset + 2]) & 0xFF) << 8)
                | (ord($hash[$offset + 3]) & 0xFF);
        return str_pad((string) ($valeur % 1000000), 6, '0', STR_PAD_LEFT);
    }

    private function base32Encode($binaire){
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits = '';
        foreach (str_split($binaire) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }
        $resultat = '';
        foreach (str_split($bits, 5) as $morceau) {
            $resultat .= $alphabet[bindec(str_pad($morceau, 5, '0'))];
        }
        return $resultat;
    }

    private function base32Decode($texte){
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits = '';
        foreach (str_split(strtoupper($texte)) as $c) {
            $position = strpos($alphabet, $c);
            if ($position !== false) {
                $bits .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
            }
        }
        $binaire = '';
        foreach (str_split($bits, 8) as $octet) {
            if (strlen($octet) === 8) {
                $binaire .= chr(bindec($octet));
            }
        }
        return $binaire;
    }

    // ============ CODE PAR EMAIL ============

    public function envoyerCodeEmail($id){
        $user = (new utilisateurC())->affUtilisateur($id);
        $code = (string) random_int(100000, 999999);
        //on garde le hash du code, valable 10 minutes
        $this->executer("UPDATE utilisateurs
            SET a2f_code_hash = :h, a2f_code_expiration = DATE_ADD(NOW(), INTERVAL 10 MINUTE)
            WHERE id_utilisateur = :id", [
            ":h" => hash('sha256', $code),
            ":id" => $id
        ]);
        $contenu = '<p>Bonjour ' . htmlspecialchars($user['prenom'] . ' ' . $user['nom'], ENT_QUOTES, 'UTF-8') . ',</p>'
            . '<p>Votre code de vérification <strong>Carthage Santé</strong> est :</p>'
            . '<p style="font-size:24px;font-weight:bold;letter-spacing:4px;">' . $code . '</p>'
            . '<p>Ce code est valable 10 minutes. Si vous n\'êtes pas à l\'origine de cette demande, changez votre mot de passe.</p>';
        (new mailC())->envoyer($user['email'], "Votre code de vérification - Carthage Santé", $contenu);
    }

    public function verifierCodeEmail($id, $code){
        $cle = 'email_' . (int) $id;
        if ($this->limite2FA($cle, 'verifier')) {
            return false;
        }

        $code = preg_replace('/\s+/', '', (string) $code);
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT a2f_code_hash FROM utilisateurs
                WHERE id_utilisateur = :id AND a2f_code_expiration > NOW()");
            $req->execute([":id" => $id]);
            $ligne = $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
        if (!$ligne || $ligne['a2f_code_hash'] === null) {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        if (!hash_equals($ligne['a2f_code_hash'], hash('sha256', $code))) {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        //code bon : on l'efface (utilisable une seule fois)
        $this->executer("UPDATE utilisateurs SET a2f_code_hash = NULL, a2f_code_expiration = NULL
            WHERE id_utilisateur = :id", [":id" => $id]);
        $this->limite2FA($cle, 'reset');
        return true;
    }

    // ============ PAGE PROFIL : activer / desactiver ============

    public function update2FA($id, array $post){
        $erreurs = [];
        $attente = [];
        $user = (new utilisateurC())->affUtilisateur($id);
        $veutEmail = !empty($post['a2f_email']);
        $veutTotp = !empty($post['a2f_totp']);

        //---- Google Authenticator ----
        if (!$veutTotp) {
            unset($_SESSION['a2f_setup_secret']);
            if ($user['a2f_totp']) {
                $this->executer("UPDATE utilisateurs SET a2f_totp = 0, a2f_secret = NULL
                    WHERE id_utilisateur = :id", [":id" => $id]);
            }
        } elseif (!$user['a2f_totp']) {
            //pas encore active : on cree une cle (gardee en session, pas dans la base)
            if (empty($_SESSION['a2f_setup_secret'])) {
                $_SESSION['a2f_setup_secret'] = $this->genererSecret();
            }
            $code = trim($post['code_totp_verif'] ?? '');
            if ($code === '') {
                $attente[] = 'totp';
            } elseif ($this->verifierTotp($_SESSION['a2f_setup_secret'], $code)) {
                //code bon : maintenant seulement on enregistre dans la base
                $this->executer("UPDATE utilisateurs SET a2f_totp = 1, a2f_secret = :s
                    WHERE id_utilisateur = :id", [
                    ":s" => $_SESSION['a2f_setup_secret'],
                    ":id" => $id
                ]);
                unset($_SESSION['a2f_setup_secret']);
            } else {
                $erreurs[] = "Le code de l'application est incorrect.";
                $attente[] = 'totp';
            }
        }

        //---- Code par email ----
        if (!$veutEmail) {
            unset($_SESSION['a2f_email_envoye']);
            if ($user['a2f_email']) {
                $this->executer("UPDATE utilisateurs
                    SET a2f_email = 0, a2f_code_hash = NULL, a2f_code_expiration = NULL
                    WHERE id_utilisateur = :id", [":id" => $id]);
            }
        } elseif (!$user['a2f_email']) {
            $code = trim($post['code_email_verif'] ?? '');
            if ($code === '') {
                //premiere fois : on envoie le code (une seule fois)
                if (empty($_SESSION['a2f_email_envoye'])) {
                    $this->envoyerCodeEmail($id);
                    $_SESSION['a2f_email_envoye'] = true;
                }
                $attente[] = 'email';
            } elseif ($this->verifierCodeEmail($id, $code)) {
                $this->executer("UPDATE utilisateurs SET a2f_email = 1
                    WHERE id_utilisateur = :id", [":id" => $id]);
                unset($_SESSION['a2f_email_envoye']);
            } else {
                $erreurs[] = "Le code reçu par email est incorrect ou expiré (décochez puis recochez l'option pour recevoir un nouveau code).";
                $attente[] = 'email';
            }
        }

        //a2f_actif = au moins une methode activee
        $this->executer("UPDATE utilisateurs
            SET a2f_actif = IF(a2f_totp = 1 OR a2f_email = 1, 1, 0)
            WHERE id_utilisateur = :id", [":id" => $id]);

        $_SESSION['a2f_attente'] = $attente;
        
        //codes de secours : generes quand la 2FA passe de inactive a active, supprimes quand elle est desactivee
        $apres = (new utilisateurC())->affUtilisateur($id);
        if (empty($user['a2f_actif']) && !empty($apres['a2f_actif'])) {
            $_SESSION['codes_secours_affiches'] = $this->genererCodesSecours($id);
        } elseif (!empty($user['a2f_actif']) && empty($apres['a2f_actif'])) {
            $this->supprimerCodesSecours($id);
        }

        return $erreurs;
    }

    // ============ CODES DE SECOURS ============

    //genere 8 codes de secours : on garde seulement leur hash, les codes en clair sont retournes pour l'affichage (une seule fois)
    public function genererCodesSecours($id){
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; //sans 0 O 1 I pour eviter les confusions
        $codes = [];
        $hashs = [];
        for ($i = 0; $i < 8; $i++) {
            $code = '';
            for ($j = 0; $j < 8; $j++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            //on hash le code sans tiret, on l'affiche avec un tiret au milieu
            $hashs[] = hash('sha256', $code);
            $codes[] = substr($code, 0, 4) . '-' . substr($code, 4, 4);
        }
        $this->executer("UPDATE utilisateurs SET a2f_codes_secours = :c
            WHERE id_utilisateur = :id", [
            ":c" => json_encode($hashs),
            ":id" => $id
        ]);
        return $codes;
    }

    //verifie un code de secours : s'il est bon, on le supprime (utilisable une seule fois)
    public function verifierCodeSecours($id, $code){
        $cle = 'secours_' . (int) $id;
        if ($this->limite2FA($cle, 'verifier')) {
            return false;
        }
        //on enleve espaces et tirets, on met en majuscules
        $code = strtoupper(preg_replace('/[\s-]+/', '', (string) $code));
        if ($code === '') {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT a2f_codes_secours FROM utilisateurs
                WHERE id_utilisateur = :id");
            $req->execute([":id" => $id]);
            $ligne = $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
        if (!$ligne || $ligne['a2f_codes_secours'] === null) {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        $hashs = json_decode($ligne['a2f_codes_secours'], true);
        if (!is_array($hashs)) {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        $position = array_search(hash('sha256', $code), $hashs, true);
        if ($position === false) {
            $this->limite2FA($cle, 'echec');
            return false;
        }
        //code bon : on le retire de la liste
        unset($hashs[$position]);
        $this->executer("UPDATE utilisateurs SET a2f_codes_secours = :c
            WHERE id_utilisateur = :id", [
            ":c" => json_encode(array_values($hashs)),
            ":id" => $id
        ]);
        $this->limite2FA($cle, 'reset');
        return true;
    }

    //combien de codes de secours il reste
    public function nombreCodesSecours($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT a2f_codes_secours FROM utilisateurs
                WHERE id_utilisateur = :id");
            $req->execute([":id" => $id]);
            $ligne = $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
        if (!$ligne || $ligne['a2f_codes_secours'] === null) {
            return 0;
        }
        $hashs = json_decode($ligne['a2f_codes_secours'], true);
        return is_array($hashs) ? count($hashs) : 0;
    }

    //supprime tous les codes (quand la 2FA est desactivee)
    public function supprimerCodesSecours($id){
        $this->executer("UPDATE utilisateurs SET a2f_codes_secours = NULL
            WHERE id_utilisateur = :id", [":id" => $id]);
    }

    private function limite2FA($cle, $action = 'verifier'){
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $maxEssais = 3;
        $dureeBlocage = 300; // 5 minutes
        $maintenant = time();
        $bloques = $_SESSION['a2f_bloque_jusqua'] ?? [];
        $essais  = $_SESSION['a2f_rate'] ?? [];

        // Si le blocage est fini, on nettoie
        if (!empty($bloques[$cle]) && $bloques[$cle] <= $maintenant){
            unset($bloques[$cle], $essais[$cle]);
        }


        if ($action === 'verifier'){
            $_SESSION['a2f_bloque_jusqua'] = $bloques;
            $_SESSION['a2f_rate'] = $essais;
            return !empty($bloques[$cle]) && $bloques[$cle] > $maintenant;
        }
        if ($action === 'echec'){
            $essais[$cle] = ($essais[$cle] ?? 0) + 1;
            if ($essais[$cle] >= $maxEssais) {
                $bloques[$cle] = $maintenant + $dureeBlocage;
                $essais[$cle] = 0;
            }
            $_SESSION['a2f_rate'] = $essais;
            $_SESSION['a2f_bloque_jusqua'] = $bloques;
            return;
        }
        if ($action === 'reset'){
            unset($essais[$cle], $bloques[$cle]);
            $_SESSION['a2f_rate'] = $essais;
            $_SESSION['a2f_bloque_jusqua'] = $bloques;
        }
    }
}
?>
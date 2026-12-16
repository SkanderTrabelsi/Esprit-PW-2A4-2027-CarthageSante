<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/document.php';
require_once __DIR__ . '/rendez_vousC.php';
require_once __DIR__ . '/pythonC.php';   // metiers 25 et 26 (Python)
// ============ CONTROLLER : tout le SQL de documents + la gestion des fichiers ============
class documentC{

    const TAILLE_MAX = 5 * 1024 * 1024;     // 5 Mo
    // vrai type du fichier => extension qu'on lui donne
    const MIMES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];

    // ---------- Les types de document permis selon le role ----------
    public function typesAutorises($role){
        if ($role === 'medecin') {
            return ['compte_rendu', 'autre'];
        }
        return ['analyse', 'radio', 'photo', 'autre'];     // patient
    }

    // ---------- SECURITE : le rdv est-il accessible a cet utilisateur ? ----------
    // Renvoie le rdv si OK (patient du rdv ou medecin du rdv, rdv non annule), sinon false
    public function accesRdv($id_rdv, $id_utilisateur, $role){
        $rdvCtrl = new rendez_vousC();
        $rdv = $rdvCtrl->affRdv($id_rdv);
        if (!$rdv || $rdv['statut'] === 'annule') {
            return false;
        }
        if ($role === 'patient' && (int) $rdv['id_patient'] === (int) $id_utilisateur) {
            return $rdv;
        }
        if ($role === 'medecin' && (int) $rdv['id_medecin'] === $rdvCtrl->idMedecinParUtilisateur($id_utilisateur)) {
            return $rdv;
        }
        return false;
    }
        // ---------- API QR code : adresse de l'image QR d'un document ----------
    // Le QR contient le lien vers voir_document.php (le lien reste protege par la connexion)
    public function lienQr($idDocument, $taille = 90){
        $schema = !empty($_SERVER['HTTPS']) ? 'https' : 'http';
        $dossier = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $lienDocument = $schema . '://' . $_SERVER['HTTP_HOST'] . $dossier . '/voir_document.php?id=' . (int) $idDocument;
        return 'https://api.qrserver.com/v1/create-qr-code/?size=' . (int) $taille . 'x' . (int) $taille
            . '&data=' . urlencode($lienDocument);
    }
    // ---------- READ : les documents d'un rdv avec le nom de la personne qui a depose ----------
    public function listeParRdv($id_rdv){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT d.*, u.nom, u.prenom, u.role
                                 FROM documents d
                                 JOIN utilisateurs u ON d.id_utilisateur = u.id_utilisateur
                                 WHERE d.id_rendez_vous = :id
                                 ORDER BY d.date_creation DESC, d.id_document DESC");
            $req->execute([":id" => $id_rdv]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- READ : un seul document ----------
    public function affDocument($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM documents WHERE id_document = :id");
            $req->execute([":id" => $id]);
            return $req->fetch();   // tableau, ou false si introuvable
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- CREATE ----------
    public function addDocument($d){
        $db = config::getConnexion();
        try{
            // date_creation se remplit toute seule (valeur par defaut de la base)
            $req = $db->prepare("INSERT INTO documents (id_rendez_vous, id_utilisateur, type_document, url_fichier)
                                 VALUES (:r, :u, :t, :f)");
            $req->execute([
                ":r" => $d->id_rendez_vous,
                ":u" => $d->id_utilisateur,
                ":t" => $d->type_document,
                ":f" => $d->url_fichier
            ]);
             return (int) $db->lastInsertId();   // METIER 26 : on a besoin de l'id du document qu'on vient de deposer
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- UPDATE : changer le type, et (facultatif) remplacer le fichier ----------
    // $nouvelleUrl = null -> on garde le fichier actuel
    public function updateDocument($id, $type, $nouvelleUrl = null){
        $db = config::getConnexion();
        try{
            if ($nouvelleUrl === null) {
                $req = $db->prepare("UPDATE documents SET type_document = :t WHERE id_document = :id");
                $req->execute([":t" => $type, ":id" => $id]);
            } else {
                $ancien = $this->affDocument($id);       // pour supprimer l'ancien fichier
                $req = $db->prepare("UPDATE documents SET type_document = :t, url_fichier = :f WHERE id_document = :id");
                $req->execute([":t" => $type, ":f" => $nouvelleUrl, ":id" => $id]);
                if ($ancien) {
                    $this->supprimerFichier($ancien['url_fichier']);
                }
            }
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- DELETE : la ligne de la base ET le fichier ----------
    public function removeDocument($id){
        $db = config::getConnexion();
        try{
            $doc = $this->affDocument($id);
            $req = $db->prepare("DELETE FROM documents WHERE id_document = :id");
            $req->execute([":id" => $id]);
            if ($doc) {
                $this->supprimerFichier($doc['url_fichier']);
            }
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- CONTROLE DE SAISIE : $post = $_POST, $fichier = $_FILES['fichier'] ----------
    // $obligatoire = true pour un ajout (fichier requis), false pour une modification
    public function controleSaisie(array $post, array $fichier, $role, $obligatoire): array{
        $erreurs = [];

        // 1) type : une des valeurs permises pour ce role
        $type = trim($post['type_document'] ?? '');
        if (!in_array($type, $this->typesAutorises($role), true)) {
            $erreurs[] = "Le type de document est invalide.";
        }

        // 2) fichier
        $code = $fichier['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($code === UPLOAD_ERR_NO_FILE) {
            if ($obligatoire) {
                $erreurs[] = "Veuillez choisir un fichier.";
            }
        } elseif ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
            $erreurs[] = "Fichier trop lourd (5 Mo maximum).";
        } elseif ($code !== UPLOAD_ERR_OK) {
            $erreurs[] = "Erreur pendant l'envoi du fichier.";
        } elseif ($fichier['size'] > self::TAILLE_MAX) {
            $erreurs[] = "Fichier trop lourd (5 Mo maximum).";
        } else {
            // on verifie le VRAI type du fichier (pas l'extension donnee par l'utilisateur)
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
            if (!isset(self::MIMES[$mime])) {
                $erreurs[] = "Seuls les fichiers JPG, PNG et PDF sont acceptés.";
            }
        }

        return $erreurs;
    }

    // ---------- Y a-t-il un fichier envoye dans ce champ ? ----------
    public function fichierEnvoye(array $fichier): bool{
        return ($fichier['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    // ---------- Enregistre le fichier sur le serveur (a appeler APRES controleSaisie) ----------
    // Renvoie le chemin a stocker en base, ou false si le deplacement echoue
    public function enregistrerFichier(array $fichier){
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
        $dossier = __DIR__ . '/../../Views/assets/uploads/documents/';

        // on cree le dossier + un .htaccess qui interdit l'acces direct (donnees de sante)
        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }
        if (!file_exists($dossier . '.htaccess')) {
            file_put_contents($dossier . '.htaccess', "Require all denied\n");
        }

        // nom unique : on ne garde JAMAIS le nom d'origine
        $nom = 'doc_' . bin2hex(random_bytes(8)) . '.' . self::MIMES[$mime];
        if (!move_uploaded_file($fichier['tmp_name'], $dossier . $nom)) {
            return false;
        }
        return '../../Views/assets/uploads/documents/' . $nom;
    }

    // ---------- Supprime un fichier du disque ----------
    public function supprimerFichier($url){
        $chemin = __DIR__ . '/../../Views/assets/uploads/documents/' . basename($url);   // basename = securite
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }
        // ================= IMAGES : metiers 25 (comparaison) et 26 (doublons) =================

    // Le document est-il une image (JPG ou PNG) ? Les PDF ne sont pas compares.
    public function estImage(array $doc): bool{
        return in_array(strtolower(pathinfo($doc['url_fichier'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true);
    }

    // Chemin reel du fichier sur le disque
    public function cheminDisque(array $doc): string{
        return __DIR__ . '/../../Views/assets/uploads/documents/' . basename($doc['url_fichier']);   // basename = securite
    }

    // ---------- METIER 25 : les photos d'un patient chez CE medecin (tous leurs rdv, sauf annules) ----------
    public function imagesPatientPourMedecin($idMedecin, $idPatient): array{
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT d.id_document, d.type_document, d.url_fichier, rv.date_rendez_vous
                                 FROM documents d
                                 JOIN rendez_vous rv ON d.id_rendez_vous = rv.id_rendez_vous
                                 WHERE rv.id_patient = :p AND rv.id_medecin = :m AND rv.statut <> 'annule'
                                 ORDER BY rv.date_rendez_vous DESC, d.id_document DESC");
            $req->execute([":p" => (int) $idPatient, ":m" => (int) $idMedecin]);
            $images = [];
            foreach ($req->fetchAll() as $d) {
                if ($this->estImage($d) && is_file($this->cheminDisque($d))) {
                    $images[] = $d;
                }
            }
            return $images;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- METIER 26 : documents (images) avec lesquels on compare un nouveau document ----------
    // medecin : seulement les documents de CE rdv / patient : tous ses documents (tous ses rdv)
    private function candidatsDoublon($idNouveau, array $rdv, $role): array{
        $db = config::getConnexion();
        try{
            if ($role === 'medecin') {
                $req = $db->prepare("SELECT d.* FROM documents d
                                     WHERE d.id_rendez_vous = :r AND d.id_document <> :n");
                $req->execute([":r" => (int) $rdv['id_rendez_vous'], ":n" => (int) $idNouveau]);
            } else {
                $req = $db->prepare("SELECT d.* FROM documents d
                                     JOIN rendez_vous rv ON d.id_rendez_vous = rv.id_rendez_vous
                                     WHERE rv.id_patient = :p AND d.id_document <> :n");
                $req->execute([":p" => (int) $rdv['id_patient'], ":n" => (int) $idNouveau]);
            }
            $candidats = [];
            foreach ($req->fetchAll() as $d) {
                if ($this->estImage($d) && is_file($this->cheminDisque($d))) {
                    $candidats[] = $d;
                }
            }
            return $candidats;
        }catch(Exception $e){
            return [];
        }
    }

    // ---------- METIER 26 : le document qu'on vient de deposer ressemble-t-il a un document deja depose ? ----------
    // Renvoie le document existant le plus proche, ou null (pas un doublon, pas une image, ou Python indisponible)
    public function chercherDoublon($idNouveau, array $rdv, $role){
        $nouveau = $this->affDocument($idNouveau);
        if (!$nouveau || !$this->estImage($nouveau) || !is_file($this->cheminDisque($nouveau))) {
            return null;
        }
        $candidats = $this->candidatsDoublon($idNouveau, $rdv, $role);
        if (empty($candidats)) {
            return null;
        }
        $res = (new pythonC())->chercherDoublon(
            $this->cheminDisque($nouveau),
            array_map(fn($d) => $this->cheminDisque($d), $candidats)
        );
        if (!$res || empty($res['doublon'])) {
            return null;     // la detection est une aide : si elle echoue, le depot reste valide
        }
        return $candidats[(int) $res['index']];
    }
        // ---------- READ (admin) : tous les documents + rdv + auteur + patient, avec recherche ----------
    public function listeAdmin($q = ''){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT d.*, rv.date_rendez_vous,
                                        ua.prenom AS auteur_prenom, ua.nom AS auteur_nom, ua.role AS auteur_role,
                                        up.prenom AS patient_prenom, up.nom AS patient_nom
                                 FROM documents d
                                 JOIN rendez_vous rv ON d.id_rendez_vous = rv.id_rendez_vous
                                 JOIN utilisateurs ua ON d.id_utilisateur = ua.id_utilisateur
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 WHERE CONCAT(up.prenom, ' ', up.nom) LIKE :q1
                                    OR CONCAT(ua.prenom, ' ', ua.nom) LIKE :q2
                                    OR d.type_document LIKE :q3
                                 ORDER BY d.date_creation DESC
                                 LIMIT 200");
            $req->execute([":q1" => "%$q%", ":q2" => "%$q%", ":q3" => "%$q%"]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
}
?>
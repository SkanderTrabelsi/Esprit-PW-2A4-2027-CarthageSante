<?php
/** MODULE 1 — URGENCES : création et suivi des alertes par l'utilisateur. */
$pageTitle="Alertes d'urgence"; $currentPage="alertes";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/urgences/UrgenceController.php';
if (empty($_SESSION['id_utilisateur'])) { header('Location: login.php'); exit; }
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
$esc=fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$service=new UrgenceController(); $erreur=''; $succes='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['csrf_token'],(string)($_POST['csrf']??''))) { $erreur="Session expirée. Rechargez la page."; }
    else {
        $d=['titre'=>trim($_POST['titre']??''),'type_urgence'=>$_POST['type_urgence']??'','description'=>trim($_POST['description']??''),'localisation'=>trim($_POST['localisation']??''),'niveau_priorite'=>$_POST['niveau_priorite']??'moyenne',
        'nom_equipement'=>trim($_POST['nom_equipement']??''),'type_besoin'=>$_POST['type_besoin']??'autre','groupe_sanguin'=>($_POST['groupe_sanguin']??'')==='NA'?'':($_POST['groupe_sanguin']??''),'quantite'=>$_POST['quantite']??1,'description_equipement'=>trim($_POST['description_equipement']??'')];
        if($d['titre']===''||$d['description']===''||$d['localisation']===''||!in_array($d['type_urgence'],['don_sang','medicale','materiel','autre'],true)||!in_array($d['niveau_priorite'],['faible','moyenne','elevee','critique'],true)) $erreur="Veuillez remplir correctement les champs obligatoires.";
        elseif($d['nom_equipement']===''||$d['description_equipement']===''||!in_array($d['type_besoin'],['sang','materiel_medical','medicament','autre'],true)||(int)$d['quantite']<1||($d['type_besoin']==='sang'&&!in_array($d['groupe_sanguin'],['A+','A-','B+','B-','AB+','AB-','O+','O-'],true))) $erreur="Tous les champs du besoin sont obligatoires. Pour un besoin de sang, choisissez un groupe sanguin valide.";
        else { try{$service->creerAlerte((int)$_SESSION['id_utilisateur'],$d);$succes="Votre alerte a été enregistrée."; }catch(Throwable $e){$erreur="Impossible d'enregistrer l'alerte. Vérifiez la base de données."; } }
    }
}
$alertes=$service->mesAlertes((int)$_SESSION['id_utilisateur']);
function libAlerte($v){return ['don_sang'=>'Don de sang','medicale'=>'Urgence médicale','materiel'=>'Matériel','autre'=>'Autre'][$v]??$v;}
function libStatutA($v){return ['en_attente'=>'En attente','en_cours'=>'En cours','traitee'=>'Traitée','annulee'=>'Annulée'][$v]??$v;}
?>
<!DOCTYPE html><html lang="fr"><?php require './includes/head.php'; ?>
<body class="index-page"><?php require './includes/navbar.php'; ?>
<main class="main"><section class="section"><div class="container" style="padding-top:110px">
<div class="section-title module-page-title"><h2>Alertes d'urgence</h2><p>Signalez un besoin urgent et suivez son traitement.</p></div>
<?php if($erreur):?><div class="alert alert-danger"><?= $esc($erreur) ?></div><?php endif;?>
<?php if($succes):?><div class="alert alert-success"><?= $esc($succes) ?></div><?php endif;?>
<div class="row g-4"><div class="col-lg-5"><div class="card shadow-sm border-0 module-form-card"><div class="card-body p-4">
<div class="module-form-heading"><span class="module-form-icon"><i class="bi bi-exclamation-triangle"></i></span><div><h4 class="mb-0">Créer une alerte</h4><p>Les champs marqués * sont obligatoires.</p></div></div><form class="js-validated-form"  method="post"><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>">
<div class="mb-3"><label class="form-label">Titre *</label><input class="form-control" name="titre"></div>
<div class="mb-3"><label class="form-label">Type d'urgence *</label><select class="form-select" name="type_urgence"><option value="">Choisir...</option><option value="don_sang">Don de sang</option><option value="medicale">Urgence médicale</option><option value="materiel">Matériel</option><option value="autre">Autre</option></select></div>
<div class="mb-3"><label class="form-label">Priorité *</label><select class="form-select" name="niveau_priorite"><option value="faible">Faible</option><option value="moyenne" selected>Moyenne</option><option value="elevee">Élevée</option><option value="critique">Critique</option></select></div>
<div class="mb-3"><label class="form-label">Localisation *</label><input class="form-control" name="localisation" placeholder="Ville, adresse..."></div>
<div class="mb-3"><label class="form-label">Description *</label><textarea class="form-control" name="description" rows="3"></textarea></div>
<fieldset class="module-form-section"><legend><i class="bi bi-box-seam"></i>Besoin associé</legend>
<div class="mb-3"><label class="form-label">Type de besoin *</label><select class="form-select" name="type_besoin"><option value="sang">Sang</option><option value="materiel_medical">Matériel médical</option><option value="medicament">Médicament</option><option value="autre">Autre</option></select></div>
<div class="mb-3"><label class="form-label">Nom du besoin *</label><input class="form-control" name="nom_equipement" placeholder="Ex. O+ / fauteuil roulant"></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Groupe sanguin (choisir Non applicable si nécessaire)</label><select class="form-select" name="groupe_sanguin"><option value="NA" selected>Non applicable</option><?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g):?><option><?= $g ?></option><?php endforeach;?></select></div><div class="col-md-6 mb-3"><label class="form-label">Quantité *</label><input class="form-control" type="text" inputmode="numeric" name="quantite" value="1"></div></div>
<div class="mb-3"><label class="form-label">Détails du besoin *</label><textarea class="form-control" name="description_equipement" rows="2"></textarea></div>
<button class="btn btn-primary w-100" type="submit"><i class="bi bi-send me-2"></i>Envoyer l'alerte</button></fieldset></form></div></div></div>
<div class="col-lg-7"><h4 class="mb-3">Mes alertes</h4><?php if(!$alertes):?><div class="alert alert-light">Vous n'avez pas encore créé d'alerte.</div><?php endif;?>
<?php foreach($alertes as $a):$historiqueAlerte=$service->historiqueAlerte((int)$a['id_alerte'],(int)$_SESSION['id_utilisateur']);?><div class="card shadow-sm border-0 mb-3"><div class="card-body"><div class="d-flex justify-content-between flex-wrap gap-2"><h5><?= $esc($a['titre']) ?></h5><span class="badge bg-info text-dark"><?= $esc(libStatutA($a['statut'])) ?></span></div><p class="mb-1"><?= $esc(libAlerte($a['type_urgence'])) ?> · Priorité <?= $esc($a['niveau_priorite']) ?></p><p class="mb-1"><i class="bi bi-geo-alt"></i> <?= $esc($a['localisation']) ?></p><p><?= nl2br($esc($a['description'])) ?></p>
<?php if(!empty($a['medecin_affecte'])):?><p class="mb-1"><strong>Médecin affecté :</strong> <?= $esc($a['medecin_affecte']) ?></p><?php endif;?>
<div class="border-top pt-2 mt-2"><strong>Évolution du traitement</strong><ul class="small mb-2"><?php foreach($historiqueAlerte as $ha):?><li><?= $esc(date('d/m/Y H:i',strtotime($ha['date_changement']))) ?> — <?= $esc($ha['message']) ?></li><?php endforeach;?></ul></div>
<small class="text-muted">Créée le <?= $esc(date('d/m/Y H:i',strtotime($a['date_creation']))) ?></small></div></div><?php endforeach;?>
<a class="btn btn-outline-primary" href="equipements.php">Voir mes besoins en équipements</a></div></div></div></section></main>
<?php require './includes/footer.php'; require './includes/scripts.php'; ?></body></html>
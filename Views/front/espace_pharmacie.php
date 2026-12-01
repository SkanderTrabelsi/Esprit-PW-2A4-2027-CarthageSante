<?php
$pageTitle = "Mon espace";
$currentPage = "espace_pharmacie.php";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';
require_once '../../Controllers/front/pharmacieC.php';
require_once '../../Controllers/front/stockC.php';

// compte conecter kahaw ichouf page 
if (empty($_SESSION['id_utilisateur']) || $_SESSION['role'] !== 'pharmacie') {
    header('Location: ./login.php');
    exit;
} 

//importation donne du compte
$utilisateurCtrl = new utilisateurC();
$user = $utilisateurCtrl->affUtilisateur($_SESSION['id_utilisateur']);

//importation doonne pro
$pharmacieCtrl = new pharmacieC();
$pro = $pharmacieCtrl->affpharmacie($_SESSION['id_utilisateur']);

//importation stock de la pharmacie
$stockCtrl = new stockC();
$liste = $stockCtrl->listeStock($pro['id_pharmacie'])->fetchAll();
//listes med et cat mawjoudin deja pour les datalist du formulaire d'ajout
$listeMedicaments = (new medicamentC())->listeMedicament()->fetchAll();
$listeCategories = (new categorieC())->listeCategorie()->fetchAll();

$erreurs = [];
$erreursAjout = [];
$succes = "";
if (isset($_GET['ajout'])) {
    $succes = "Le médicament a été ajouté à votre stock.";
} elseif (isset($_GET['modif'])) {
    $succes = "Le médicament a été modifié.";
} elseif (isset($_GET['suppr'])) {
    $succes = "Le médicament a été retiré de votre stock.";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    //ajout d'un medicament au stock
        if ($formType === 'ajout_stock') {
            $erreursAjout = $stockCtrl->ajouterStock($pro['id_pharmacie'], $_POST, $_FILES);
            if (empty($erreursAjout)) {
                header('Location: espace_pharmacie.php?ajout=ok');
                exit; 
            }
        }
    //modification d'une carte
        elseif ($formType === 'modif_stock') {
            $erreurs = $stockCtrl->modifierStock($pro['id_pharmacie'], $_POST, $_FILES);
            if (empty($erreurs)) {
                header('Location: espace_pharmacie.php?modif=ok');
                exit;
            }
        }
    //retirer du stock
        elseif ($formType === 'suppr_stock') {
            $erreurs = $stockCtrl->supprimerStock($pro['id_pharmacie'], $_POST['id_stock'] ?? 0);
            if (empty($erreurs)) {
                header('Location: espace_pharmacie.php?suppr=ok');
                exit;
            }
        }
}

?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>


<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">
        <!-- Page Title -->
            <div class="page-title page-title-compact">
                <div class="heading">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Mon espace</h1>
                                <p class="mb-0">
                                    Gérez vos informations votre stock de medicament et reservation
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="breadcrumbs">
                    <div class="container">
                        <ol>
                            <li><a href="index.php">Home</a></li>
                            <li class="current">Mon profil</li>
                        </ol>
                    </div>
                </nav>
            </div>
        <!-- Profile Section -->
        <section id="profil" class="profile contact section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-4">
                    <!-- Menu de gauche -->
                        <div class="col-lg-3">
                            <div class="profile-card">
                                <div class="text-center mb-4">
                                    <img src="../<?php echo($_SESSION['photo']) ?>" alt="Photo de profil"
                                        class="profile-avatar">
                                </div>
                              <div class="profile-identity">
                                    <strong class="profile-name"><?php echo($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?></strong>
                                </div>
                                <div class="profile-nav nav nav-pills flex-column" id="profile-nav" role="tablist">
                                    <a href="#stock" class="nav-link active" data-bs-toggle="pill" role="tab"
                                        aria-selected="true">
                                        <i class="bi bi-person" aria-hidden="true"></i> Stock medicament
                                    </a>
                                    <a href="#reservation" class="nav-link" data-bs-toggle="pill" role="tab">
                                        <i class="bi bi-shield-lock" aria-hidden="true"></i> Reservation medicament
                                    </a>
                                </div>
                            </div>
                        </div>

                    <!-- Contenu -->
                        <div class="col-lg-9">
                            <!-- messages err et susc -->
                                <!-- msg err -->
                                    <?php if (!empty($erreurs)): ?>
                                        <div class="alert alert-danger mb-4" role="alert">
                                            <ul class="mb-0">
                                                <?php foreach ($erreurs as $err): ?>
                                                    <li><?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                <!-- msg suces -->
                                    <?php if (!empty($succes)){ ?>
                                        <div class="alert alert-success mb-4" role="alert">
                                            <?= htmlspecialchars((string) $succes, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    <?php }?>
                            <div class="tab-content">
                            <!-- stock -->
                                <div class="tab-pane fade show active" id="stock" role="tabpanel">
                                    <div class="contact-form-card">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h2 class="mb-0">Votre stock de medicament</h2>
                                            <button type="button" class="btn btn-submit w-auto px-4" data-bs-toggle="modal" data-bs-target="#modalAjout">
                                                <i class="bi bi-plus-lg"></i> Ajouter un médicament
                                            </button>
                                        </div>
                                        <p>Ces informations sont visibles sur votre page pharmacie par tous les clients.</p>
                                        <!--recherche-->
                                            <div class="input-group stock-search-group mb-4">
                                            <span class="input-group-text">
                                                <i class="bi bi-search" aria-hidden="true"></i>
                                            </span>
                                            <input type="search" id="med_cat-search" class="form-control"
                                                placeholder="par médicament ou catégorie"
                                                aria-label="Rechercher un médicament ou une catégorie" />
                                            </div>
                                        <!-- catalogue des medicaments -->
                                            <div class="row g-4" id="catalogue-stock">
                                                <?php foreach ($liste as $item): ?>
                                                    <!--couleur du badge selon la quantite-->
                                                        <?php
                                                            if ((int) $item['quantite'] === 0) {
                                                                $badge = 'text-bg-danger';
                                                                $etat = 'Rupture';
                                                            } elseif ((int) $item['quantite'] <= 5) {
                                                                $badge = 'text-bg-warning';
                                                                $etat = 'Stock faible';
                                                            } else {
                                                                $badge = 'text-bg-success';
                                                                $etat = 'En stock';
                                                            }
                                                        ?>
                                                    <div class="col-sm-6 col-lg-4 stock-card-col">
                                                        <div class="card medicament-card h-100" data-bs-toggle="modal" data-bs-target="#modalModif"
                                                            data-id_pharmacie="<?= (int) $pro['id_pharmacie'] ?>"
                                                            data-id_stock="<?= (int) $item['id_stock'] ?>"
                                                            data-nom="<?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-categorie="<?= htmlspecialchars($item['categorie'], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-description="<?= htmlspecialchars($item['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                            data-description_categorie="<?= htmlspecialchars($item['description_categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                            data-prix="<?= htmlspecialchars($item['prix'], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-quantite="<?= (int) $item['quantite'] ?>"
                                                            data-image="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-seule="<?= ((int) $item['nb_pharmacies'] === 1) ? '1' : '0' ?>">
                                                            <img src="../<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                                class="card-img-top medicament-img"
                                                                alt="<?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?>">
                                                            <div class="card-body">
                                                                <span class="badge text-bg-light mb-2">
                                                                    <?= htmlspecialchars($item['categorie'], ENT_QUOTES, 'UTF-8') ?>
                                                                </span>
                                                                <h3 class="card-title h5">
                                                                    <?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                                </h3>
                                                                <p class="medicament-prix mb-2">
                                                                    <?= number_format($item['prix'], 3, ',', ' ') ?> DT
                                                                </p>
                                                                <span class="badge <?= $badge ?>"><?= $etat ?></span>
                                                                <small class="text-body-secondary ms-1">Quantité : <?= (int) $item['quantite'] ?></small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                                <!-- acueun recherche coresp -->
                                                    <div class="col-12 d-none" id="aucun-resultat-recherche">
                                                        <p class="text-center text-body-secondary mb-0">
                                                            Aucun médicament ou catégorie ne correspond à votre recherche.
                                                        </p>
                                                    </div>
                                                <!-- liste vide -->
                                                <?php if (empty($liste)): ?>
                                                    <div class="col-12">
                                                        <p class="text-center mb-0">Aucun médicament dans votre stock pour le moment.</p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                    </div>
                                </div>
                            <!-- reservation -->
                                <div class="tab-pane fade" id="reservation" role="tabpanel">
                                    <div class="contact-form-card">
                                        <h2>Les reservation des clients</h2>
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="form_type" value="reservation">
                                            <div class="row gx-4">
                                                     

                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-submit w-auto px-5">
                                                        Enregistrer les modifications
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!-- fin Contenu -->
                </div>
            </div>
        </section>
    </main>

    <!-- modal ajout medicament -->
        <div class="modal fade" id="modalAjout" tabindex="-1" aria-labelledby="titreModalAjout" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titreModalAjout">Ajouter un médicament</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data" id="formAjout">
                        <input type="hidden" name="form_type" value="ajout_stock">
                        <div class="modal-body">
                            <!-- erreurs de l'ajout -->
                            <?php if (!empty($erreursAjout)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        <?php foreach ($erreursAjout as $err): ?>
                                            <li><?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <p class="small text-body-secondary">
                                Tapez le nom du médicament : s'il existe déjà dans le catalogue, sa catégorie et sa description seront reprises.
                            </p>
                            <div class="row gx-4 gy-3">
                                <div class="col-md-6">
                                    <label for="nom_medicament" class="form-label">Nom du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="nom_medicament" name="nom_medicament"
                                            list="liste-medicaments" autocomplete="off"
                                            value="<?= htmlspecialchars($_POST['nom_medicament'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <datalist id="liste-medicaments">
                                                <?php foreach ($listeMedicaments as $m): ?>
                                                    <option value="<?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                                        data-categorie="<?= htmlspecialchars($m['categorie'], ENT_QUOTES, 'UTF-8') ?>"
                                                        data-description="<?= htmlspecialchars($m['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                <?php endforeach; ?>
                                            </datalist>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="categorie" class="form-label">Catégorie</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="categorie" name="categorie"
                                            list="liste-categories" autocomplete="off"
                                            value="<?= htmlspecialchars($_POST['categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <datalist id="liste-categories">
                                                <?php foreach ($listeCategories as $c): ?>
                                                    <option value="<?= htmlspecialchars($c['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                                        data-description="<?= htmlspecialchars($c['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                <?php endforeach; ?>
                                            </datalist>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="description" class="form-label">Description du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control" id="description" name="description" rows="2"><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="description_categorie" class="form-label">Description de la catégorie</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control" id="description_categorie" name="description_categorie" rows="2"><?= htmlspecialchars($_POST['description_categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="prix" class="form-label">Prix (DT)</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="prix" name="prix" inputmode="decimal"
                                            placeholder="3,500"
                                            value="<?= htmlspecialchars($_POST['prix'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="quantite" class="form-label">Quantité en stock</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="quantite" name="quantite" inputmode="numeric"
                                            placeholder="25"
                                            value="<?= htmlspecialchars($_POST['quantite'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="image" class="form-label">Image</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-submit w-auto px-4">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <!-- modal fiche / modification d'un medicament -->
        <div class="modal fade" id="modalModif" tabindex="-1" aria-labelledby="titreModalModif" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titreModalModif">Fiche du médicament</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data" id="formModif">
                        <input type="hidden" name="form_type" value="modif_stock">
                        <input type="hidden" name="id_stock" id="modif_id_stock" value="">
                        <input type="hidden" name="id_pharmacie" id="modif_id_pharmacie" value="">
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <img id="modif_apercu" alt="Image du médicament" class="apercu-medicament">
                            </div>
                            <!-- note : medicament partage avec d'autres pharmacies -->
                            <div class="alert alert-info" id="modif_note">
                                Médicament proposé par d'autres pharmacies: son nom, sa catégorie ne peuvent pas être modifiés.
                            </div>
                            <div class="row gx-4 gy-3">
                                <div class="col-md-6">
                                    <label for="modif_nom" class="form-label">Nom du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-body-secondary" readonly id="modif_nom" name="nom_medicament" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="modif_categorie" class="form-label">Catégorie</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-body-secondary" readonly list="liste-categories" id="modif_categorie" name="categorie" autocomplete="off">
                                    </div>
                                    <div class="list-group suggestions-liste d-none" id="suggestions-modif-categorie"></div>
                                </div>
                                <div class="col-12">
                                    <label for="modif_description" class="form-label">Description du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control bg-body-secondary" readonly id="modif_description" name="description" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="modif_description_categorie" class="form-label">Description de la catégorie</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control bg-body-secondary" readonly id="modif_description_categorie" name="description_categorie" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="modif_prix" class="form-label">Prix (DT)</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="modif_prix" name="prix" inputmode="decimal">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="modif_quantite" class="form-label">Quantité en stock</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="modif_quantite" name="quantite" inputmode="numeric">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="modif_image" class="form-label">Nouvelle image</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="modif_image" name="image" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-outline-danger" id="btnSupprimer" data-bs-toggle="modal" data-bs-target="#modalSuppr">
                                <i class="bi bi-trash"></i> Retirer de mon stock
                            </button>
                            <div>
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-submit w-auto px-4">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- modal retirer du stock -->
        <div class="modal fade" id="modalSuppr" tabindex="-1" aria-labelledby="titreModalSuppr" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titreModalSuppr">Retirer ce médicament ?</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form action="" method="post" id="formSuppr">
                        <input type="hidden" name="form_type" value="suppr_stock">
                        <input type="hidden" name="id_stock" id="suppr_id_stock" value="">
                        <div class="modal-body">
                            <p class="mb-0">
                                Voulez-vous vraiment retirer <strong id="suppr_nom"></strong> de votre stock ?
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-danger">Oui, retirer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/espace_pharmacie.js"></script>
    <!-- pour que le modal mayetsakarch kif famma erreur -->
        <?php if (!empty($erreursAjout)): ?>
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            new bootstrap.Modal(document.getElementById('modalAjout')).show();
        });
        </script>
        <?php endif; ?>
</body>
</html>

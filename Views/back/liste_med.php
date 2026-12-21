<?php
$pageTitle = "Liste des medicaments";
$currentPage = "liste_med";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/medicamentC.php';
require_once '../../Controllers/front/categorieC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

//importation liste des medicaments lkolhom
$mc = new medicamentC();
$liste = $mc->listeMedicament()->fetchAll();
//declaration categorie
$cc = new categorieC();
$listeCategories = (new categorieC())->listeCategorie()->fetchAll();


$erreurs = [];
$erreursAjout = [];
$succes = "";
if (isset($_GET['ajout'])) {
    $succes = "Le médicament a été ajouté.";
} elseif (isset($_GET['modif'])) {
    $succes = "Le médicament a été modifié.";
} elseif (isset($_GET['suppr'])) {
    $succes = "Le médicament a été retiré.";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    //ajout d'un medicament
        if ($formType === 'ajout') {
            $erreursAjout = $mc->ajoutMed($_POST);
            if (empty($erreursAjout)) {
                header('Location: liste_med.php?ajout=ok');
                exit; 
            }
        }
    //modification d'une carte
        elseif ($formType === 'modif') {
            $erreurs = $mc->modifierMed($_POST);
            if (empty($erreurs)) {
                header('Location: liste_med.php?modif=ok');
                exit;
            }
        }
    //retirer du stock
        elseif ($formType === 'suppr') {
            $erreurs = $mc->supprimerMed($_POST['id'] ?? 0);
            if (empty($erreurs)) {
                header('Location: liste_med.php?suppr=ok');
                exit;
            }
        }
}
?>

<!DOCTYPE html>
<html lang="fr">
<?php require_once './includes/head.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php require_once './includes/header.php'; ?>
        <?php require_once './includes/sidebar.php'; ?>
        <main class="app-main">
            <!--begin::App Content Header-->
                <div class="app-content-header">
                    <!--begin::Container--> 
                    <div class="container-fluid">
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-sm-6">
                                <h1 class="mb-0 fs-3">Liste de tous les medicaments</h1>
                            </div>
                            <div class="col-sm-6">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">medicaments</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content Header-->
            <!--begin::App Content-->
                <div class="app-content">
                    <!--begin::Container-->
                    <div class="container-fluid">
                        <!--msg err et sucs-->
                            <?php if (!empty($erreurs)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        <?php foreach ($erreurs as $err): ?>
                                            <li><?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($succes)): ?>
                                <div class="alert alert-success" role="alert">
                                    <?= htmlspecialchars((string) $succes, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php endif; ?>
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-12">
                                <!--begin::Card-->
                                <div class="card mb-4">
                                    <!--El Header du tableau-->
                                        <div class="card-header">
                                            <div class="row g-2 align-items-center">
                                                <div class="col-12 col-md-4">
                                                    <h3 class="card-title">Dictionaire des medicaments</h3>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                                        <div class="input-group input-group-sm w-auto">
                                                            <!--recherche-->
                                                                <span class="input-group-text">
                                                                    <i class="bi bi-search" aria-hidden="true"></i>
                                                                </span>
                                                                <input type="search" id="med_cat-search" class="form-control"
                                                                    placeholder="par médicament ou catégorie"
                                                                    aria-label="Rechercher un médicament ou une catégorie" />
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjout">
                                                            <i class="bi bi-plus-lg"></i>
                                                            Ajouter un médicament
                                                        </button> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    <!--El tbleau daffichage-->
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle m-0">
                                                    <thead>
                                                        <tr>
                                                            <th>nom</th>
                                                            <th>description</th>
                                                            <th>categorie</th>
                                                            <th>posologie</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>    
                                                <!-- affichages des utilisateurs --> 
                                                    <tbody>
                                                        <?php if (empty($liste)) { ?>
                                                            <tr>
                                                                <td colspan="7" class="text-center">Aucun medicament à afficher</td>
                                                            </tr>
                                                        <?php } ?>
                                                        <?php foreach($liste as $m) { 
                                                            $c = $cc->affCategorie($m['id_categorie']);
                                                            $m['categorie'] = $c['nom'];
                                                            ?>
                                                            <tr data-nom="<?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                                                data-cat="<?= htmlspecialchars($m['categorie'], ENT_QUOTES, 'UTF-8') ?>">
                                                                <td>   
                                                                    <span><?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?></span>                                                               
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($m['description'], ENT_QUOTES, 'UTF-8') ?>
                                                                </td>
                                                                <td>
                                                                    <span>
                                                                        <?= htmlspecialchars($m['categorie'], ENT_QUOTES, 'UTF-8') ?>
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <span>
                                                                        <?= htmlspecialchars($m['posologie'], ENT_QUOTES, 'UTF-8') ?>
                                                                    </span>
                                                                </td>
                                                                <!-- les buttons -->
                                                                    <td class="text-end"> 
                                                                        <div class="btn-group btn-group-sm"> 
                                                                            <!-- btn modifier --> 
                                                                                <button type="button" class="btn btn-sm btn-outline-rose"
                                                                                    data-bs-toggle="modal" data-bs-target="#modalModif"
                                                                                    aria-label="Modifier"    
                                                                                    title="Modifier"                                                                
                                                                                    data-id="<?= $m['id_medicament'] ?>"
                                                                                    data-nom="<?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?>" 
                                                                                    data-cat="<?= $m['id_categorie'] ?>"
                                                                                    data-des="<?= htmlspecialchars($m['description'], ENT_QUOTES, 'UTF-8') ?>"
                                                                                    data-poso="<?= htmlspecialchars($m['posologie'], ENT_QUOTES, 'UTF-8') ?>"
                                                                                    >                                                                      
                                                                                    <i class="bi bi-pencil-square" aria-hidden="true"> </i>
                                                                                </button>
                                                                            <!-- btn suprimer -->                                                                             
                                                                                <button type="button" class="btn btn-outline-danger"
                                                                                    data-bs-toggle="modal" data-bs-target="#modalSuppr"
                                                                                    aria-label="Supprimer"    
                                                                                    title="Supprimer"                                                                
                                                                                    data-id="<?= $m['id_medicament'] ?>"
                                                                                    data-nom="<?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?>" 
                                                                                    >                                                                      
                                                                                    <i class="bi bi-trash" aria-hidden="true"> </i>
                                                                                </button>
                                                                        </div>
                                                                    </td>
                                                            </tr>
                                                        <?php } ?>                                               
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    
                                    <!--Footer du tableau-->
                                        <div class="card-footer clearfix">
                                            <!--nb utilisateur total-->
                                            <div class="float-start pt-1 fs-7 text-body-secondary">
                                                Total : <?= count($liste) ?> medicament(s)
                                            </div>
                                        </div>
                                    
                                </div>
                                <!--end::Card-->
                            </div>
                            <!-- /.col -->
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content-->
        </main>

    <!-- modal ajout medicament -->
        <div class="modal fade" id="modalAjout" tabindex="-1" aria-labelledby="titreModalAjout" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titreModalAjout">Ajouter un médicament</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form action="" method="post" id="formAjout">
                        <input type="hidden" name="form_type" value="ajout">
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
                            </p>
                            <div class="row gx-4 gy-3">
                                <div class="col-md-6">
                                    <label for="nom" class="form-label">Nom du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="nom" name="nom_medicament"
                                            list="liste-medicaments" autocomplete="off"
                                            value="<?= htmlspecialchars($_POST['nom_medicament'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="categorie" class="form-label">Catégorie</label>
                                    <span></span>
                                    <div class="input-group">
                                            <select class="form-control" id="categorie" name="categorie">
                                                <option value="">Selectioner une categorie</option>
                                                <?php foreach ($listeCategories as $c): ?>
                                                    <option value="<?= htmlspecialchars($c['id_categorie'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <?= htmlspecialchars($c['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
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
                                    <label for="posologie" class="form-label">posologie du medicament qui va etre utiliser par l'ia</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control" id="posologie" name="posologie" rows="2"><?= htmlspecialchars($_POST['posologie'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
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
        <?php require_once './includes/footer.php'; ?>
    <!-- modal retirer -->
        <div class="modal fade" id="modalSuppr" tabindex="-1" aria-labelledby="titreModalSuppr" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titreModalSuppr">Retirer ce médicament ?</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form action="" method="post" id="formSuppr">
                        <input type="hidden" name="form_type" value="suppr">
                        <input type="hidden" name="id" id="suppr_id" value="">
                        <div class="modal-body">
                            <p class="mb-0">
                                Voulez-vous vraiment retirer <strong id="suppr_nom"></strong>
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
    <!-- modification d'un medicament -->
        <div class="modal fade" id="modalModif" tabindex="-1" aria-labelledby="titreModalModif" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titreModalModif">Fiche du médicament</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data" id="formModif">
                        <input type="hidden" name="form_type" value="modif">
                        <input type="hidden" name="id" id="modif_id" value="">
                        <div class="modal-body">
                            <div class="row gx-4 gy-3">
                                <div class="col-md-6">
                                    <label for="modif_nom" class="form-label">Nom du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="modif_nom" name="nom_medicament" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="categorie" class="form-label">Catégorie</label>
                                    <span></span>
                                    <div class="input-group">
                                        <select class="form-control" id="modif_categorie" name="categorie">
                                            <?php foreach ($listeCategories as $c): ?>
                                                <option value="<?= htmlspecialchars($c['id_categorie'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($c['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-12">
                                    <label for="modif_description" class="form-label">Description du médicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control" id="modif_description" name="description" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="modif_posologie" class="form-label">Posologie du medicament</label>
                                    <span></span>
                                    <div class="input-group">
                                        <textarea class="form-control"  id="modif_posologie" name="posologie" rows="2"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <div>
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-submit w-auto px-4">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/liste_med et liste_cat.js"></script>
    <!-- pour ouvrir le modal si ya erreur -->
    <?php if (!empty($erreursAjout)): ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        new bootstrap.Modal(document.getElementById('modalAjout')).show();
    });
    </script>
    <?php endif; ?>
</body>

</html>
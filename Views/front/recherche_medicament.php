<?php
$pageTitle = "Trouver un medicament";
$currentPage = "recherche_medicament";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/stockC.php';
require_once '../../Controllers/front/categorieC.php';

if (!function_exists('h')) {
    function h($val) {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

//les criteres de recherche (url)
$nom = trim($_GET['nom'] ?? '');
$idCat = (int) ($_GET['categorie'] ?? 0);
$garde = isset($_GET['garde']) ? 1 : 0;

//categories pour le select
$categories = (new categorieC())->listeCategorie()->fetchAll();

//resultats
$resultats = (new stockC())->rechercheMedicament($nom, $idCat, $garde)->fetchAll();

//on regroupe les resultats par medicament (ils sont deja tries du moins cher au plus cher)
$medicaments = [];
foreach ($resultats as $r) {
    $idm = $r['id_medicament'];
    if (!isset($medicaments[$idm])) {
        $medicaments[$idm] = [
            'nom' => $r['medicament'],
            'categorie' => $r['categorie'],
            'description' => $r['description'],
            'image' => $r['image'],
            'pharmacies' => []
        ];
    }
    $medicaments[$idm]['pharmacies'][] = $r;
}

//si rien n'est disponible : le medicament existe-t-il ? on propose des alternatives de la meme categorie
$alternatives = [];
if (empty($medicaments) && $nom !== '') {
    $existants = (new medicamentC())->medicamentsParNom($nom);
    if (!empty($existants)) {
        $nomIndispo = $existants[0]['nom'];
        $categorieAlt = $existants[0]['categorie'];
        $alternatives = (new stockC())->alternatives($existants[0]['id_categorie'], $garde)->fetchAll();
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
        <!-- Titre de la page -->
        <div class="page-title page-title-compact">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Trouver un médicament</h1>
                            <p class="mb-0">Comparez les prix et la disponibilité dans les pharmacies</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Médicaments</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section id="recherche-medicament" class="find-a-doctor section">
            <div class="container">

                <!-- Barre de recherche -->
                <div class="search-section">
                    <form class="search-form" action="" method="get">
                        <div class="search-input-group">
                            <div class="input-wrapper">
                                <i class="bi bi-capsule"></i>
                                <input type="text" class="form-control" name="nom" value="<?= h($nom) ?>"
                                    placeholder="Nom du médicament" autocomplete="off">
                            </div>
                            <div class="select-wrapper">
                                <i class="bi bi-tags"></i>
                                <select class="form-select" name="categorie">
                                    <option value="0">Toutes les catégories</option>
                                    <?php foreach ($categories as $c) { ?>
                                        <option value="<?= (int) $c['id_categorie'] ?>" <?= ($idCat === (int) $c['id_categorie']) ? 'selected' : '' ?>>
                                            <?= h($c['nom']) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <button type="submit" class="search-btn">
                                <i class="bi bi-search"></i>
                                Rechercher
                            </button>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="garde" id="garde" <?= $garde ? 'checked' : '' ?>>
                            <label class="form-check-label" for="garde">Pharmacies de garde seulement</label>
                        </div>
                    </form>
                </div>

                <!-- Resultats -->
                <p class="text-muted mt-4">
                    <?= count($medicaments) ?> médicament(s) trouvé(s)
                </p>

                <?php if (empty($medicaments)) { ?>
                    <div class="alert alert-info text-center">
                        Aucun médicament disponible ne correspond à votre recherche.
                    </div>
                <?php }
                if (!empty($alternatives)) { ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <strong><?= h($nomIndispo) ?></strong> n'est actuellement disponible dans aucune pharmacie<?= $garde ? ' de garde' : '' ?>.
                        Voici des alternatives de la même catégorie (<strong><?= h($categorieAlt) ?></strong>) en stock :
                    </div>

                    <div class="row g-3 mb-3">
                        <?php foreach ($alternatives as $a) { ?>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <img src="../<?= h($a['image']) ?>" alt="<?= h($a['medicament']) ?>" class="apercu-medicament">
                                        <h2 class="h6 mt-2"><?= h($a['medicament']) ?></h2>
                                        <p class="small text-body-secondary mb-3">
                                            À partir de <strong><?= number_format($a['prix_min'], 3, ',', ' ') ?> DT</strong><br>
                                            dans <?= (int) $a['nb_pharmacies'] ?> pharmacie(s)
                                        </p>
                                        <a href="recherche_medicament.php?nom=<?= urlencode($a['medicament']) ?><?= $garde ? '&garde=on' : '' ?>"
                                            class="btn btn-sm btn-primary">Voir les pharmacies</a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <p class="small text-body-secondary">
                        Une alternative n'a pas toujours la même composition : demandez conseil à votre pharmacien ou à votre médecin avant de remplacer un médicament.
                    </p>
                <?php } ?>
                <?php foreach ($medicaments as $m) { ?>
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-2 text-center">
                                    <img src="../<?= h($m['image']) ?>" alt="<?= h($m['nom']) ?>" class="apercu-medicament">
                                </div>
                                <div class="col-md-10">
                                    <span class="badge text-bg-light mb-1"><?= h($m['categorie']) ?></span>
                                    <h2 class="h5"><?= h($m['nom']) ?></h2>
                                    <p class="small text-body-secondary">
                                        <?= h(mb_strimwidth($m['description'] ?? '', 0, 160, '…', 'UTF-8')) ?>
                                    </p>
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Pharmacie</th>
                                                    <th>Ville</th>
                                                    <th>Prix</th>
                                                    <th>Disponibilité</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($m['pharmacies'] as $i => $r) { ?>
                                                    <tr>
                                                        <td>
                                                            <a href="pharmacie.php?id=<?= (int) $r['id_pharmacie'] ?>"><?= h($r['nom_officine']) ?></a>
                                                            <?php if ((int) $r['est_de_garde'] === 1) { ?>
                                                                <span class="badge text-bg-danger">De garde</span>
                                                            <?php } elseif ($r['type_ouverture'] === 'nuit') { ?>
                                                                <span class="badge text-bg-info">De nuit</span>
                                                            <?php } ?>
                                                        </td>
                                                        <td><?= h($r['ville']) ?></td>
                                                        <td>
                                                            <strong><?= number_format($r['prix'], 3, ',', ' ') ?> DT</strong>
                                                            <?php if ($i === 0 && count($m['pharmacies']) > 1) { ?>
                                                                <span class="badge text-bg-success">Le moins cher</span>
                                                            <?php } ?>
                                                        </td>
                                                        <td>
                                                            <?php if ((int) $r['quantite'] <= 5) { ?>
                                                                <span class="badge text-bg-warning">Stock faible</span>
                                                            <?php } else { ?>
                                                                <span class="badge text-bg-success">En stock</span>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="text-end">
                                                            <a href="pharmacie.php?id=<?= (int) $r['id_pharmacie'] ?>" class="btn btn-sm btn-primary">Voir / Réserver</a>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>
        </section>
    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>

</html>
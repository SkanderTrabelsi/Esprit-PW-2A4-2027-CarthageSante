
<?php

$cheminController = __DIR__ . '/../../Controllers/AlerteUrgence/Back/AlerteUrgenceController.php';

if (!file_exists($cheminController)) {
    die("Erreur : contrôleur introuvable.");
}

require_once $cheminController;

$controller = new AlerteUrgenceController();
$alertes = $controller->afficher();

require_once __DIR__ . '/../includes/header.php';

?>

<div class="container">

    <h1>Gestion des alertes d'urgence</h1>

    <p style="color:#667085; margin-top:-15px;">
        Consultez et gérez les différentes alertes enregistrées.
    </p>

    <a href="index.php?page=ajouter_alerte" class="btn">
        + Ajouter une alerte
    </a>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Localisation</th>
                    <th>Date</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($alertes)): ?>

                <?php foreach ($alertes as $alerte): ?>

                    <?php
                    $priorite = strtolower($alerte['niveau_priorite']);

                    $classePriorite = [
                        'faible' => 'badge-success',
                        'moyenne' => 'badge-info',
                        'haute' => 'badge-warning',
                        'critique' => 'badge-danger'
                    ][$priorite] ?? 'badge-neutral';

                    $statut = strtolower($alerte['statut']);

                    $classeStatut = [
                        'en_attente' => 'badge-warning',
                        'en_cours' => 'badge-info',
                        'traitee' => 'badge-success'
                    ][$statut] ?? 'badge-neutral';
                    ?>

                    <tr>

                        <td>
                            #<?= (int)$alerte['id_alerte'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($alerte['type_urgence']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($alerte['localisation']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($alerte['date_alerte']) ?>
                        </td>

                        <td>
                            <span class="badge <?= $classePriorite ?>">
                                <?= htmlspecialchars($alerte['niveau_priorite']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge <?= $classeStatut ?>">
                                <?= htmlspecialchars($alerte['statut']) ?>
                            </span>
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="index.php?page=modifier_alerte&id=<?= (int)$alerte['id_alerte'] ?>"
                                    class="btn"
                                >
                                    Modifier
                                </a>

                                <a
                                    href="index.php?page=details_alerte&id=<?= (int)$alerte['id_alerte'] ?>"
                                    class="btn btn-secondary"
                                >
                                    Détails
                                </a>

                                <form
                                    method="POST"
                                    action="index.php?page=supprimer_alerte"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette alerte ?');"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$alerte['id_alerte'] ?>"
                                    >

                                    <button type="submit" class="btn-danger">
                                        Supprimer
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="empty-state">
                        <p>Aucune alerte d'urgence enregistrée.</p>

                        <a href="index.php?page=ajouter_alerte" class="btn">
                            Ajouter la première alerte
                        </a>
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


<?php
require_once __DIR__ . '/../../Controllers/AlerteUrgence/Back/AlerteUrgenceController.php';

$controller = new AlerteUrgenceController();
$alertes = $controller->afficher();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Gestion des alertes d'urgence</h1>

    <a href="index.php?page=ajouter_alerte" class="btn">
        + Ajouter une alerte
    </a>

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
        <?php foreach ($alertes as $alerte): ?>
            <tr>
                <td><?= htmlspecialchars($alerte['id_alerte']) ?></td>
                <td><?= htmlspecialchars($alerte['type_urgence']) ?></td>
                <td><?= htmlspecialchars($alerte['localisation']) ?></td>
                <td><?= htmlspecialchars($alerte['date_alerte']) ?></td>
                <td><?= htmlspecialchars($alerte['niveau_priorite']) ?></td>
                <td><?= htmlspecialchars($alerte['statut']) ?></td>

                <td>
                    <a href="index.php?page=modifier_alerte&id=<?= (int)$alerte['id_alerte'] ?>">
                        Modifier
                    </a>

                    <a href="index.php?page=details_alerte&id=<?= (int)$alerte['id_alerte'] ?>">
                        Détails
                    </a>

                    <form method="POST" action="index.php?page=supprimer_alerte"
                          onsubmit="return confirm('Supprimer cette alerte ?')">
                        <input type="hidden" name="id"
                               value="<?= (int)$alerte['id_alerte'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

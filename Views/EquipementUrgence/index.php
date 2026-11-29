
<?php
require_once __DIR__ . '/../../Controllers/EquipementUrgence/Back/EquipementUrgenceController.php';

$controller = new EquipementUrgenceController();
$equipements = $controller->afficher();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Gestion des équipements d'urgence</h1>

    <a href="index.php?page=ajouter_equipement" class="btn">
        + Ajouter un équipement
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Alerte</th>
                <th>Type de besoin</th>
                <th>Équipement</th>
                <th>Groupe sanguin</th>
                <th>Quantité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($equipements as $equipement): ?>
            <tr>
                <td><?= (int)$equipement['id_equipement'] ?></td>
                <td><?= htmlspecialchars($equipement['type_urgence']) ?></td>
                <td><?= htmlspecialchars($equipement['type_besoin']) ?></td>
                <td><?= htmlspecialchars($equipement['nom_equipement']) ?></td>
                <td><?= htmlspecialchars($equipement['groupe_sanguin'] ?? '') ?></td>
                <td><?= (int)$equipement['quantite'] ?></td>
                <td><?= htmlspecialchars($equipement['statut']) ?></td>

                <td>
                    <a href="index.php?page=modifier_equipement&id=<?= (int)$equipement['id_equipement'] ?>">
                        Modifier
                    </a>

                    <a href="index.php?page=details_equipement&id=<?= (int)$equipement['id_equipement'] ?>">
                        Détails
                    </a>

                    <form method="POST" action="index.php?page=supprimer_equipement"
                          onsubmit="return confirm('Supprimer cet équipement ?')">
                        <input type="hidden" name="id"
                               value="<?= (int)$equipement['id_equipement'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

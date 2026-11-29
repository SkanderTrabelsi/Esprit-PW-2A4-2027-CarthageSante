
<?php

require_once __DIR__ . '/../../Controllers/EquipementUrgence/Back/EquipementUrgenceController.php';

$controller = new EquipementUrgenceController();
$equipements = $controller->afficher();

require_once __DIR__ . '/../includes/header.php';

?>

<div class="container">

    <h1>Gestion des équipements d'urgence</h1>

    <p style="color:#667085; margin-top:-15px;">
        Consultez les équipements et les besoins associés aux alertes.
    </p>

    <a href="index.php?page=ajouter_equipement" class="btn">
        + Ajouter un équipement
    </a>

    <div class="table-responsive">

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

            <?php if (!empty($equipements)): ?>

                <?php foreach ($equipements as $equipement): ?>

                    <?php
                    $statut = strtolower($equipement['statut']);

                    $classeStatut = [
                        'en_attente' => 'badge-warning',
                        'disponible' => 'badge-success',
                        'utilise' => 'badge-neutral'
                    ][$statut] ?? 'badge-info';
                    ?>

                    <tr>

                        <td>
                            #<?= (int)$equipement['id_equipement'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($equipement['type_urgence']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($equipement['type_besoin']) ?>
                        </td>

                        <td>
                            <strong>
                                <?= htmlspecialchars($equipement['nom_equipement']) ?>
                            </strong>
                        </td>

                        <td>
                            <?= htmlspecialchars($equipement['groupe_sanguin'] ?? '') ?: '—' ?>
                        </td>

                        <td>
                            <?= (int)$equipement['quantite'] ?>
                        </td>

                        <td>
                            <span class="badge <?= $classeStatut ?>">
                                <?= htmlspecialchars($equipement['statut']) ?>
                            </span>
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="index.php?page=modifier_equipement&id=<?= (int)$equipement['id_equipement'] ?>"
                                    class="btn"
                                >
                                    Modifier
                                </a>

                                <a
                                    href="index.php?page=details_equipement&id=<?= (int)$equipement['id_equipement'] ?>"
                                    class="btn btn-secondary"
                                >
                                    Détails
                                </a>

                                <form
                                    method="POST"
                                    action="index.php?page=supprimer_equipement"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet équipement ?');"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$equipement['id_equipement'] ?>"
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
                    <td colspan="8" class="empty-state">

                        <p>Aucun équipement d'urgence enregistré.</p>

                        <a href="index.php?page=ajouter_equipement" class="btn">
                            Ajouter le premier équipement
                        </a>

                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

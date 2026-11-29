
<?php

require_once __DIR__ . '/../../../Models/AlerteUrgence.php';

$model = new AlerteUrgence();
$alertes = $model->afficher();

$edit = null;

if (isset($_GET['edit'])) {
    $edit = $model->trouver((int)$_GET['edit']);
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

require_once __DIR__ . '/includes/header.php';

?>

<h1>Gestion des alertes d'urgence</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="card">
        Opération effectuée avec succès !
    </div>
<?php endif; ?>

<div class="card">
    <h2><?= $edit ? 'Modifier une alerte' : 'Créer une alerte' ?></h2>

    <form method="POST"
          action="../Back/AlerteUrgenceController.php?action=<?= $edit ? 'modifier' : 'ajouter' ?>">

        <?php if ($edit): ?>
            <input type="hidden" name="id_alerte"
                   value="<?= h($edit['id_alerte']) ?>">
        <?php else: ?>
            <label>ID utilisateur (temporaire pour le test)</label>
            <input type="number" name="id_utilisateur" required>
        <?php endif; ?>

        <label>Type d'urgence</label>
        <input type="text" name="type_urgence"
               value="<?= h($edit['type_urgence'] ?? '') ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= h($edit['description'] ?? '') ?></textarea>

        <label>Localisation</label>
        <input type="text" name="localisation"
               value="<?= h($edit['localisation'] ?? '') ?>" required>

        <label>Niveau de priorité</label>
        <select name="niveau_priorite">
            <?php foreach (['Faible','Moyen','Eleve','Critique'] as $p): ?>
                <option value="<?= $p ?>"
                    <?= ($edit['niveau_priorite'] ?? 'Moyen') === $p ? 'selected' : '' ?>>
                    <?= $p ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($edit): ?>
            <label>Statut</label>
            <select name="statut">
                <?php foreach (['En attente','En cours','Resolue'] as $s): ?>
                    <option value="<?= $s ?>"
                        <?= $edit['statut'] === $s ? 'selected' : '' ?>>
                        <?= $s ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>

        <button type="submit">
            <?= $edit ? 'Enregistrer les modifications' : 'Ajouter l’alerte' ?>
        </button>

        <?php if ($edit): ?>
            <a class="btn secondary" href="index.php">Annuler</a>
        <?php endif; ?>

    </form>
</div>

<div class="card">
    <h2>Liste des alertes</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Localisation</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($alertes as $a): ?>
            <tr>
                <td><?= h($a['id_alerte']) ?></td>
                <td><?= h($a['type_urgence']) ?></td>
                <td><?= h($a['localisation']) ?></td>
                <td><?= h($a['niveau_priorite']) ?></td>
                <td><?= h($a['statut']) ?></td>
                <td>
                    <div class="actions">
                        <a class="btn secondary"
                           href="index.php?edit=<?= h($a['id_alerte']) ?>">
                            Modifier
                        </a>

                        <form method="POST"
                              action="../Back/AlerteUrgenceController.php?action=supprimer"
                              onsubmit="return confirm('Supprimer cette alerte et ses besoins associés ?')">
                            <input type="hidden" name="id_alerte"
                                   value="<?= h($a['id_alerte']) ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

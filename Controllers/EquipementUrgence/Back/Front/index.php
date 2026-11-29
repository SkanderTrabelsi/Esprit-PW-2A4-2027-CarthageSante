
<?php

require_once __DIR__ . '/../../../Models/EquipementUrgence.php';

$model = new EquipementUrgence();

$besoins = $model->afficher();
$alertes = $model->afficherAlertes();

$edit = null;

if (isset($_GET['edit'])) {
    $edit = $model->trouver((int)$_GET['edit']);
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

require_once __DIR__ . '/includes/header.php';

?>

<h1>Gestion des besoins d'urgence</h1>

<div class="card">
    <h2><?= $edit ? 'Modifier un besoin' : 'Ajouter un besoin' ?></h2>

    <form method="POST"
          action="../Back/EquipementUrgenceController.php?action=<?= $edit ? 'modifier' : 'ajouter' ?>">

        <?php if ($edit): ?>
            <input type="hidden" name="id_equipement"
                   value="<?= h($edit['id_equipement']) ?>">
        <?php endif; ?>

        <label>Alerte d'urgence associée</label>

        <select name="id_alerte" required>
            <option value="">Choisir une alerte</option>

            <?php foreach ($alertes as $a): ?>
                <option value="<?= h($a['id_alerte']) ?>"
                    <?= (string)($edit['id_alerte'] ?? '') ===
                        (string)$a['id_alerte'] ? 'selected' : '' ?>>
                    Alerte #<?= h($a['id_alerte']) ?>
                    - <?= h($a['type_urgence']) ?>
                    - <?= h($a['localisation']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Type de besoin</label>

        <select name="type_besoin" id="type_besoin" required>
            <option value="Materiel"
                <?= ($edit['type_besoin'] ?? '') === 'Materiel' ? 'selected' : '' ?>>
                Équipement matériel
            </option>

            <option value="Sang"
                <?= ($edit['type_besoin'] ?? '') === 'Sang' ? 'selected' : '' ?>>
                Besoin en don de sang
            </option>
        </select>

        <label>Nom de l'équipement ou du besoin</label>

        <input type="text" name="nom_equipement"
               value="<?= h($edit['nom_equipement'] ?? '') ?>"
               placeholder="Exemple : Trousse de secours ou Don de sang"
               required>

        <div id="bloodField">
            <label>Groupe sanguin recherché</label>

            <select name="groupe_sanguin">
                <option value="">Choisir un groupe</option>

                <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                    <option value="<?= $g ?>"
                        <?= ($edit['groupe_sanguin'] ?? '') === $g ? 'selected' : '' ?>>
                        <?= $g ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <label>Quantité demandée (unités)</label>

        <input type="number" name="quantite" min="1"
               value="<?= h($edit['quantite'] ?? 1) ?>" required>

        <label>Description</label>

        <textarea name="description"><?= h($edit['description'] ?? '') ?></textarea>

        <?php if ($edit): ?>
            <label>Statut</label>

            <select name="statut">
                <?php foreach (['En attente','Disponible','Indisponible'] as $s): ?>
                    <option value="<?= $s ?>"
                        <?= $edit['statut'] === $s ? 'selected' : '' ?>>
                        <?= $s ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>

        <button type="submit">
            <?= $edit ? 'Modifier le besoin' : 'Ajouter le besoin' ?>
        </button>

        <?php if ($edit): ?>
            <a class="btn secondary" href="index.php">Annuler</a>
        <?php endif; ?>

    </form>
</div>

<div class="card">
    <h2>Liste des besoins</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Alerte</th>
                <th>Type</th>
                <th>Nom</th>
                <th>Groupe sanguin</th>
                <th>Quantité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($besoins as $b): ?>
            <tr>
                <td><?= h($b['id_equipement']) ?></td>
                <td>#<?= h($b['id_alerte']) ?></td>
                <td><?= h($b['type_besoin']) ?></td>
                <td><?= h($b['nom_equipement']) ?></td>
                <td><?= h($b['groupe_sanguin'] ?? '-') ?></td>
                <td><?= h($b['quantite']) ?></td>
                <td><?= h($b['statut']) ?></td>
                <td>
                    <a class="btn secondary"
                       href="index.php?edit=<?= h($b['id_equipement']) ?>">
                        Modifier
                    </a>

                    <form method="POST"
                          action="../Back/EquipementUrgenceController.php?action=supprimer"
                          onsubmit="return confirm('Supprimer ce besoin ?')">

                        <input type="hidden" name="id_equipement"
                               value="<?= h($b['id_equipement']) ?>">

                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
const typeBesoin = document.getElementById('type_besoin');
const bloodField = document.getElementById('bloodField');

function afficherGroupeSanguin() {
    bloodField.style.display =
        typeBesoin.value === 'Sang' ? 'block' : 'none';
}

typeBesoin.addEventListener('change', afficherGroupeSanguin);
afficherGroupeSanguin();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

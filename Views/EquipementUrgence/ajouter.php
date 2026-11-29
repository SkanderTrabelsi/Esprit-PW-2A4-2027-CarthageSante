
<?php
require_once __DIR__ . '/../../Controllers/EquipementUrgence/Back/EquipementUrgenceController.php';

$controller = new EquipementUrgenceController();
$resultat = $controller->ajouter();

$erreurs = $resultat['erreurs'];
$alertes = $resultat['alertes'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Ajouter un équipement d'urgence</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="error"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form method="POST" id="equipementForm" novalidate>

        <label>Alerte associée</label>
        <select name="id_alerte" required>
            <option value="">Choisir une alerte</option>

            <?php foreach ($alertes as $alerte): ?>
                <option value="<?= (int)$alerte['id_alerte'] ?>">
                    <?= (int)$alerte['id_alerte'] ?>
                    - <?= htmlspecialchars($alerte['type_urgence']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Type de besoin</label>
        <select name="type_besoin" required>
            <option value="">Choisir</option>
            <option value="materiel">Matériel médical</option>
            <option value="sang">Sang</option>
            <option value="medicament">Médicament</option>
            <option value="autre">Autre</option>
        </select>

        <label>Nom de l'équipement</label>
        <input type="text" name="nom_equipement"
               required maxlength="255">

        <label>Groupe sanguin (si nécessaire)</label>
        <select name="groupe_sanguin">
            <option value="">Non applicable</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>

        <label>Quantité</label>
        <input type="number" name="quantite"
               min="1" required>

        <label>Description</label>
        <textarea name="description" required
                  minlength="5" maxlength="1000"></textarea>

        <label>Statut</label>
        <select name="statut" required>
            <option value="en_attente">En attente</option>
            <option value="disponible">Disponible</option>
            <option value="utilise">Utilisé</option>
        </select>

        <button type="submit">Enregistrer</button>
        <a href="index.php?page=equipements">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

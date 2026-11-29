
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

    <p style="color:#667085; margin-top:-15px; margin-bottom:25px;">
        Enregistrez un nouveau besoin associé à une alerte d'urgence.
    </p>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="error">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endforeach; ?>

    <form method="POST" id="equipementForm" novalidate>

        <div class="form-group">
            <label for="id_alerte">Alerte associée *</label>

            <select id="id_alerte" name="id_alerte" required>
                <option value="">Sélectionner une alerte</option>

                <?php foreach ($alertes as $alerte): ?>
                    <option value="<?= (int)$alerte['id_alerte'] ?>">
                        Alerte #<?= (int)$alerte['id_alerte'] ?>
                        - <?= htmlspecialchars($alerte['type_urgence']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label for="type_besoin">Type de besoin *</label>

            <select id="type_besoin" name="type_besoin" required>
                <option value="">Sélectionner un besoin</option>
                <option value="materiel">Matériel médical</option>
                <option value="sang">Sang</option>
                <option value="medicament">Médicament</option>
                <option value="autre">Autre</option>
            </select>
        </div>

        <div class="form-group">
            <label for="nom_equipement">Nom de l'équipement *</label>

            <input
                type="text"
                id="nom_equipement"
                name="nom_equipement"
                maxlength="255"
                required
                placeholder="Exemple : Matériel médical"
            >
        </div>

        <div class="form-group">
            <label for="groupe_sanguin">
                Groupe sanguin (si nécessaire)
            </label>

            <select id="groupe_sanguin" name="groupe_sanguin">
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
        </div>

        <div class="form-group">
            <label for="quantite">Quantité *</label>

            <input
                type="number"
                id="quantite"
                name="quantite"
                min="1"
                required
                placeholder="Indiquer la quantité"
            >
        </div>

        <div class="form-group">
            <label for="description">Description *</label>

            <textarea
                id="description"
                name="description"
                required
                minlength="5"
                maxlength="1000"
                placeholder="Informations complémentaires..."
            ></textarea>
        </div>

        <div class="form-group">
            <label for="statut">Statut *</label>

            <select id="statut" name="statut" required>
                <option value="en_attente">En attente</option>
                <option value="disponible">Disponible</option>
                <option value="utilise">Utilisé</option>
            </select>
        </div>

        <div class="form-actions">

            <button type="submit">
                Enregistrer l'équipement
            </button>

            <a href="index.php?page=equipements" class="btn btn-secondary">
                Annuler
            </a>

        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

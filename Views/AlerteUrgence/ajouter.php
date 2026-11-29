
<?php
require_once __DIR__ . '/../../Controllers/AlerteUrgence/Back/AlerteUrgenceController.php';

$controller = new AlerteUrgenceController();
$erreurs = $controller->ajouter();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <h1>Ajouter une alerte d'urgence</h1>

    <p style="color:#667085; margin-top:-15px; margin-bottom:25px;">
        Remplissez les informations nécessaires pour enregistrer une nouvelle alerte.
    </p>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="error">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endforeach; ?>

    <form method="POST" id="alerteForm" novalidate>

        <div class="form-group">
            <label for="id_utilisateur">Identifiant utilisateur *</label>
            <input
                type="number"
                id="id_utilisateur"
                name="id_utilisateur"
                min="1"
                required
                placeholder="Exemple : 1"
            >
        </div>

        <div class="form-group">
            <label for="type_urgence">Type d'urgence *</label>
            <select id="type_urgence" name="type_urgence" required>
                <option value="">Sélectionner un type</option>
                <option value="medicale">Médicale</option>
                <option value="accident">Accident</option>
                <option value="sang">Besoin de sang</option>
                <option value="autre">Autre</option>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea
                id="description"
                name="description"
                required
                minlength="10"
                maxlength="1000"
                placeholder="Décrivez la situation d'urgence..."
            ></textarea>
        </div>

        <div class="form-group">
            <label for="localisation">Localisation *</label>
            <input
                type="text"
                id="localisation"
                name="localisation"
                required
                maxlength="255"
                placeholder="Indiquez le lieu de l'urgence"
            >
        </div>

        <div class="form-group">
            <label for="niveau_priorite">Niveau de priorité *</label>
            <select
                id="niveau_priorite"
                name="niveau_priorite"
                required
            >
                <option value="">Sélectionner une priorité</option>
                <option value="faible">Faible</option>
                <option value="moyenne">Moyenne</option>
                <option value="haute">Haute</option>
                <option value="critique">Critique</option>
            </select>
        </div>

        <div class="form-group">
            <label for="statut">Statut *</label>
            <select id="statut" name="statut" required>
                <option value="en_attente">En attente</option>
                <option value="en_cours">En cours</option>
                <option value="traitee">Traitée</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">
                Enregistrer l'alerte
            </button>

            <a href="index.php?page=alertes" class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


<?php
require_once __DIR__ . '/../../Controllers/AlerteUrgence/Back/AlerteUrgenceController.php';

$controller = new AlerteUrgenceController();
$erreurs = $controller->ajouter();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Ajouter une alerte d'urgence</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="error"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form method="POST" id="alerteForm" novalidate>

        <label>Identifiant utilisateur</label>
        <input type="number" name="id_utilisateur"
               min="1" required>

        <label>Type d'urgence</label>
        <select name="type_urgence" required>
            <option value="">Choisir</option>
            <option value="medicale">Médicale</option>
            <option value="accident">Accident</option>
            <option value="sang">Besoin de sang</option>
            <option value="autre">Autre</option>
        </select>

        <label>Description</label>
        <textarea name="description" required
                  minlength="10" maxlength="1000"></textarea>

        <label>Localisation</label>
        <input type="text" name="localisation"
               required maxlength="255">

        <label>Niveau de priorité</label>
        <select name="niveau_priorite" required>
            <option value="">Choisir</option>
            <option value="faible">Faible</option>
            <option value="moyenne">Moyenne</option>
            <option value="haute">Haute</option>
            <option value="critique">Critique</option>
        </select>

        <label>Statut</label>
        <select name="statut" required>
            <option value="en_attente">En attente</option>
            <option value="en_cours">En cours</option>
            <option value="traitee">Traitée</option>
        </select>

        <button type="submit">Enregistrer</button>

        <a href="index.php?page=alertes">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

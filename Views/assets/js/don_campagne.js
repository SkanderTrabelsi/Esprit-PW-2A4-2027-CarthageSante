//controle de saisie du formulaire campagne (back office : ajout + modification)
const formulaire = document.getElementById("formu");

//fnc afficher les erreurs
function affe(input, message) {
    const groupe = input.closest(".input-group") || input.closest(".form-check");
    const spanErreur = groupe.previousElementSibling;
    spanErreur.classList.add("erreur-msg", "text-danger", "small", "mt-1", "mb-2");

    if (message) {
        input.classList.add("is-invalid");
        spanErreur.textContent = message;
    } else {
        input.classList.remove("is-invalid");
        spanErreur.textContent = "";
    }
}

//verifie un champ texte obligatoire avec longueur max
function texteObligatoire(input, nom, min, max) {
    const val = input.value.trim();
    if (val === "") {
        affe(input, nom + " est obligatoire.");
        return false;
    }
    if (val.length < min) {
        affe(input, nom + " doit contenir au moins " + min + " caractères.");
        return false;
    }
    if (val.length > max) {
        affe(input, nom + " ne doit pas dépasser " + max + " caractères.");
        return false;
    }
    affe(input, "");
    return true;
}

formulaire.addEventListener("submit", function (event) {
    let frmv = true;

    const titre = document.getElementById("campTitre");
    const organisateur = document.getElementById("campOrganisateur");
    const ville = document.getElementById("campVille");
    const lieu = document.getElementById("campLieu");
    const date = document.getElementById("campDate");
    const hd = document.getElementById("campHeureDebut");
    const hf = document.getElementById("campHeureFin");
    const nb = document.getElementById("campPlaces");
    const desc = document.getElementById("campDescription");

    if (!texteObligatoire(titre, "Le titre", 3, 150)) frmv = false;
    if (!texteObligatoire(organisateur, "L'organisateur", 2, 150)) frmv = false;
    if (!texteObligatoire(ville, "La ville", 2, 100)) frmv = false;
    if (!texteObligatoire(lieu, "Le lieu", 3, 255)) frmv = false;

    //date
    if (date.value === "") {
        affe(date, "La date de la campagne est obligatoire.");
        frmv = false;
    } else {
        affe(date, "");
    }

    //heures
    if (hd.value === "") {
        affe(hd, "L'heure de début est obligatoire.");
        frmv = false;
    } else {
        affe(hd, "");
    }
    if (hf.value === "") {
        affe(hf, "L'heure de fin est obligatoire.");
        frmv = false;
    } else if (hd.value !== "" && hf.value <= hd.value) {
        affe(hf, "L'heure de fin doit être après l'heure de début.");
        frmv = false;
    } else {
        affe(hf, "");
    }

    //nombre de places
    if (nb.value.trim() === "") {
        affe(nb, "Le nombre de places est obligatoire.");
        frmv = false;
    } else if (!/^\d+$/.test(nb.value.trim()) || parseInt(nb.value, 10) < 1 || parseInt(nb.value, 10) > 10000) {
        affe(nb, "Le nombre de places doit être un entier entre 1 et 10000.");
        frmv = false;
    } else {
        affe(nb, "");
    }

    //description (facultative)
    if (desc.value.length > 2000) {
        affe(desc, "La description ne doit pas dépasser 2000 caractères.");
        frmv = false;
    } else {
        affe(desc, "");
    }

    if (!frmv) {
        event.preventDefault();
    }
});

// pages back : add_campagne et modif_campagne (controle de saisie)
const formulaire = document.getElementById("formu");

//fnc afficher les erreur (le span.err est juste avant le input-group)
function affe(input, message) {
    const groupe = input.closest(".input-group");
    const spanErreur = groupe.previousElementSibling;
    spanErreur.classList.add("erreur-msg", "text-danger", "small", "mt-1", "mb-2", "d-block");

    if (message) {
        input.classList.add("is-invalid");
        spanErreur.textContent = message;
    } else {
        input.classList.remove("is-invalid");
        spanErreur.textContent = "";
    }
}

//controle saisie
formulaire.addEventListener("submit", function (event) {
    let frmv = true;
    const creation = formulaire.dataset.creation === "1";

    const titre = document.getElementById("campTitre");
    const ville = document.getElementById("campVille");
    const lieu = document.getElementById("campLieu");
    const date = document.getElementById("campDate");
    const hd = document.getElementById("campHeureDebut");
    const hf = document.getElementById("campHeureFin");
    const orga = document.getElementById("campOrganisateur");
    const places = document.getElementById("campPlaces");

    if (titre.value.trim() === "") {
        affe(titre, "Le titre est obligatoire");
        frmv = false;
    } else if (titre.value.trim().length > 150) {
        affe(titre, "Le titre ne doit pas depasser 150 caracteres");
        frmv = false;
    } else {
        affe(titre, "");
    }

    if (ville.value.trim() === "") {
        affe(ville, "La ville est obligatoire");
        frmv = false;
    } else {
        affe(ville, "");
    }

    if (lieu.value.trim() === "") {
        affe(lieu, "Le lieu est obligatoire");
        frmv = false;
    } else {
        affe(lieu, "");
    }

    const aujourdhui = new Date().toISOString().slice(0, 10);
    if (date.value === "") {
        affe(date, "La date de la campagne est obligatoire");
        frmv = false;
    } else if (creation && date.value < aujourdhui) {
        affe(date, "La date ne peut pas etre dans le passe");
        frmv = false;
    } else {
        affe(date, "");
    }

    if (hd.value === "") {
        affe(hd, "L'heure de debut est obligatoire");
        frmv = false;
    } else {
        affe(hd, "");
    }

    if (hf.value === "") {
        affe(hf, "L'heure de fin est obligatoire");
        frmv = false;
    } else if (hd.value !== "" && hf.value <= hd.value) {
        affe(hf, "L'heure de fin doit etre apres l'heure de debut");
        frmv = false;
    } else {
        affe(hf, "");
    }

    if (orga.value.trim() === "") {
        affe(orga, "L'organisateur est obligatoire");
        frmv = false;
    } else {
        affe(orga, "");
    }

    if (places.value.trim() === "") {
        affe(places, "Le nombre de places est obligatoire");
        frmv = false;
    } else if (!/^\d+$/.test(places.value.trim()) || parseInt(places.value, 10) < 1 || parseInt(places.value, 10) > 10000) {
        affe(places, "Le nombre de places doit etre un entier entre 1 et 10000");
        frmv = false;
    } else {
        affe(places, "");
    }

    //si une erreur on bloque l'envoi
    if (!frmv) {
        event.preventDefault();
    }
});

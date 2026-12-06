
"use strict";

// 1. Recuperer les formulaires
const formulaires = document.querySelectorAll("form.js-validated-form");

// 2. Fonction pour afficher les erreurs
function affe(input, message) {

    let erreur = input.parentElement.querySelector(".js-field-error");

    if (!erreur) {
        erreur = document.createElement("div");
        erreur.className = "js-field-error text-danger small";
        input.insertAdjacentElement("afterend", erreur);
    }

    if (message !== "") {
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        erreur.textContent = message;
        erreur.hidden = false;
    } else {
        input.classList.remove("is-invalid");
        erreur.textContent = "";
        erreur.hidden = true;

        if (input.value.trim() !== "") {
            input.classList.add("is-valid");
        }
    }
}

// 3. Fonction pour verifier un champ
function verifierChamp(input) {

    const valeur = String(input.value ?? "").trim();
    const nom = input.name;

    // Ignorer les champs hidden, submit et button
    if (!nom || ["hidden", "submit", "button"].includes(input.type)) {
        return true;
    }

    // 1ere condition : champ obligatoire
    if (valeur === "") {
        affe(input, "Ce champ est obligatoire.");
        return false;
    }

    // Verification du sujet
    if (nom === "sujet") {
        if (valeur.length < 4 || valeur.length > 150) {
            affe(input, "Le sujet doit contenir entre 4 et 150 caractères.");
            return false;
        }
    }

    // Verification du titre
    if (nom === "titre") {
        if (valeur.length < 5 || valeur.length > 150) {
            affe(input, "Le titre doit contenir entre 5 et 150 caractères.");
            return false;
        }

        if (/[<>]/.test(valeur)) {
            affe(input, "Les caractères < et > ne sont pas autorisés.");
            return false;
        }
    }

    // Verification de la localisation
    if (nom === "localisation") {
        if (valeur.length < 3 || valeur.length > 255) {
            affe(input, "Indiquez une localisation valide (3 à 255 caractères).");
            return false;
        }

        if (/[<>]/.test(valeur)) {
            affe(input, "Les caractères < et > ne sont pas autorisés.");
            return false;
        }
    }

    // Verification de la description
    if (nom === "description") {
        if (valeur.length < 10 || valeur.length > 5000) {
            affe(input, "La description doit contenir entre 10 et 5000 caractères.");
            return false;
        }
    }

    // Verification des details de l'equipement
    if (nom === "description_equipement") {
        if (valeur.length < 5 || valeur.length > 2000) {
            affe(input, "Les détails doivent contenir entre 5 et 2000 caractères.");
            return false;
        }
    }

    // Verification du nom de l'equipement
    if (nom === "nom_equipement") {
        if (valeur.length < 2 || valeur.length > 150) {
            affe(input, "Le nom du besoin doit contenir entre 2 et 150 caractères.");
            return false;
        }
    }

    // Verification du message
    if (nom === "message") {
        if (valeur.length < 5 || valeur.length > 3000) {
            affe(input, "La réponse doit contenir entre 5 et 3000 caractères.");
            return false;
        }
    }

    // Interdire les scripts dans certains champs
    if (
        ["description", "description_equipement", "message", "sujet", "nom_equipement"].includes(nom)
        && /<script|javascript:/i.test(valeur)
    ) {
        affe(input, "Ce contenu n'est pas autorisé.");
        return false;
    }

    // Verification de la quantite
    if (nom === "quantite") {
        const nombre = Number(valeur);

        if (!Number.isInteger(nombre) || nombre < 1 || nombre > 100000) {
            affe(input, "La quantité doit être un entier entre 1 et 100000.");
            return false;
        }
    }

    // Verification de l'identifiant de l'alerte
    if (nom === "id_alerte") {
        const nombre = Number(valeur);

        if (!Number.isInteger(nombre) || nombre < 1) {
            affe(input, "Choisissez une alerte valide.");
            return false;
        }
    }

    // Verification du groupe sanguin
    if (nom === "groupe_sanguin") {

        if (valeur === "NA") {

            const typeBesoin = input.form.querySelector("[name='type_besoin']");

            if (typeBesoin && typeBesoin.value === "sang") {
                affe(input, "Pour un besoin de sang, sélectionnez un groupe sanguin précis.");
                return false;
            }

        } else if (!/^(A|B|AB|O)[+-]$/.test(valeur)) {

            affe(input, "Groupe sanguin invalide.");
            return false;
        }
    }

    // Verification des listes deroulantes
    if (input.tagName === "SELECT" && input.value === "") {
        affe(input, "Veuillez sélectionner une option.");
        return false;
    }

    // Si toutes les conditions sont correctes
    affe(input, "");
    return true;
}

// 4. Parcourir tous les formulaires
formulaires.forEach(function(formulaire) {

    // Desactiver la validation automatique HTML
    formulaire.setAttribute("novalidate", "novalidate");

    const champs = formulaire.querySelectorAll(
        "input[name], select[name], textarea[name]"
    );

    // 5. Verifier quand on quitte un champ
    champs.forEach(function(input) {

        if (input.type === "hidden") {
            return;
        }

        input.addEventListener("blur", function() {
            verifierChamp(input);
        });

        // Verifier pendant la saisie si le champ est invalide
        input.addEventListener("input", function() {
            if (input.classList.contains("is-invalid")) {
                verifierChamp(input);
            }
        });

        // Verifier quand la valeur change
        input.addEventListener("change", function() {

            verifierChamp(input);

            // Si le type de besoin change, verifier le groupe sanguin
            if (input.name === "type_besoin") {

                const sang = formulaire.querySelector("[name='groupe_sanguin']");

                if (sang) {
                    verifierChamp(sang);
                }
            }
        });
    });

    // 6. Verifier tous les champs avant l'envoi
    formulaire.addEventListener("submit", function(event) {

        let frmv = true;

        champs.forEach(function(input) {

            if (!verifierChamp(input)) {
                frmv = false;
            }
        });

        // Si un champ est invalide, bloquer l'envoi
        if (!frmv) {

            event.preventDefault();

            const premierErreur = formulaire.querySelector(".is-invalid");

            if (premierErreur) {
                premierErreur.focus();

                premierErreur.scrollIntoView({
                    behavior: "smooth",
                    block: "center"
                });
            }
        }
    });
});

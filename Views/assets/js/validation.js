
document.addEventListener("DOMContentLoaded", function () {

    const forms = document.querySelectorAll("form[id]");

    forms.forEach(function (form) {

        const champs = form.querySelectorAll(
            "input, select, textarea"
        );

        function verifierChamp(champ) {

            let erreur = "";

            if (champ.required && champ.value.trim() === "") {
                erreur = "Ce champ est obligatoire.";
            }
            else if (!champ.checkValidity()) {
                erreur = champ.validationMessage;
            }

            let message = champ.parentElement.querySelector(
                ".erreur-validation"
            );

            if (!message) {
                message = document.createElement("small");
                message.className = "erreur-validation";
                champ.insertAdjacentElement("afterend", message);
            }

            if (erreur !== "") {
                champ.setAttribute("aria-invalid", "true");
                message.textContent = erreur;
                return false;
            }

            champ.setAttribute("aria-invalid", "false");
            message.textContent = "";

            return true;
        }

        champs.forEach(function (champ) {

            champ.addEventListener("input", function () {
                if (form.dataset.submitted === "true") {
                    verifierChamp(champ);
                }
            });

            champ.addEventListener("change", function () {
                if (form.dataset.submitted === "true") {
                    verifierChamp(champ);
                }
            });

        });

        form.addEventListener("submit", function (event) {

            form.dataset.submitted = "true";

            let valide = true;

            champs.forEach(function (champ) {
                if (!verifierChamp(champ)) {
                    valide = false;
                }
            });

            if (!valide) {
                event.preventDefault();

                const premierErreur = form.querySelector(
                    '[aria-invalid="true"]'
                );

                if (premierErreur) {
                    premierErreur.focus();
                }
            }

        });

    });

});

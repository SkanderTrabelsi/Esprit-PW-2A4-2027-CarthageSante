// formulaire d'inscription / modification d'un don (controle de saisie cote client)
const formulaire = document.getElementById("formu");
const caseDeja = document.getElementById("dejaDonne");
const blocDernier = document.getElementById("champsDernierDon");

if (formulaire) {
    const delai = parseInt(formulaire.dataset.delai, 10) || 56;
    const dateCampagne = formulaire.dataset.dateCampagne;
    const debut = formulaire.dataset.heureDebut;
    const fin = formulaire.dataset.heureFin;

    // afficher ou cacher les champs du dernier don
    function toggleDernierDon() {
        blocDernier.classList.toggle("d-none", !caseDeja.checked);
    }
    caseDeja.addEventListener("change", toggleDernierDon);
    toggleDernierDon();

    // afficher une erreur sous le champ (le span .err est dans la meme colonne)
    function affe(input, message) {
        const col = input.closest(".col-md-6, .col-12");
        const span = col.querySelector(".err");
        if (span) {
            span.textContent = message;
            span.classList.toggle("text-danger", message !== "");
        }
        input.classList.toggle("is-invalid", message !== "");
    }

    formulaire.addEventListener("submit", function (event) {
        let ok = true;
        const type = document.getElementById("typeDon");
        const nature = document.getElementById("natureDon");
        const date = document.getElementById("dateRdv");
        const heure = document.getElementById("heureRdv");
        const dateDernier = document.getElementById("dateDernierDon");
        const lieuDernier = document.getElementById("lieuDernierDon");

        // type + nature
        if (type.value === "") { affe(type, "Le type de don est obligatoire."); ok = false; } else { affe(type, ""); }
        if (nature.value === "") { affe(nature, "La nature du don est obligatoire."); ok = false; } else { affe(nature, ""); }

        // date = jour de la campagne
        if (date.value === "") {
            affe(date, "La date du rendez-vous est obligatoire."); ok = false;
        } else if (date.value !== dateCampagne) {
            affe(date, "Le rendez-vous doit avoir lieu le jour de la campagne."); ok = false;
        } else { affe(date, ""); }

        // heure dans le creneau
        if (heure.value === "") {
            affe(heure, "L'heure du rendez-vous est obligatoire."); ok = false;
        } else if (heure.value < debut || heure.value >= fin) {
            affe(heure, "L'heure doit être comprise entre " + debut + " et " + fin + "."); ok = false;
        } else { affe(heure, ""); }

        // historique de don
        if (caseDeja.checked) {
            const aujourdhui = new Date().toISOString().slice(0, 10);
            if (dateDernier.value === "") {
                affe(dateDernier, "La date du dernier don est obligatoire."); ok = false;
            } else if (dateDernier.value > aujourdhui) {
                affe(dateDernier, "La date du dernier don ne peut pas être dans le futur."); ok = false;
            } else if (type.value === "sang_total" && date.value !== "") {
                const jours = (new Date(date.value) - new Date(dateDernier.value)) / 86400000;
                if (jours < delai) {
                    affe(dateDernier, "Il faut attendre au moins " + delai + " jours entre deux dons de sang."); ok = false;
                } else { affe(dateDernier, ""); }
            } else { affe(dateDernier, ""); }

            if (lieuDernier.value.length > 255) {
                affe(lieuDernier, "Le lieu ne doit pas dépasser 255 caractères."); ok = false;
            } else { affe(lieuDernier, ""); }
        }

        if (!ok) { event.preventDefault(); }
    });
}

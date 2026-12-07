//champs recherche et filtres
const recherche = document.getElementById("pharmacie-search");
const filtreType = document.getElementById("pharmacie-type-filter");
const filtreGarde = document.getElementById("pharmacie-garde-filter");

//les cartes avec pharmacies
const cartes = document.querySelectorAll(".doctors-grid .doctor-profile[data-type]");
const msgVide = document.getElementById("aucune-pharmacie");

//filtrage par recherche et filtres
function filtrer() {
    const texte = recherche.value.trim().toLowerCase();
    const typeChoisi = filtreType.value;
    const gardeChoisie = filtreGarde.value;
    let nbVisibles = 0;

    cartes.forEach(function (carte) {
        const okType = (typeChoisi === "all" || carte.dataset.type === typeChoisi);
        const okGarde = (gardeChoisie === "all" || carte.dataset.garde === gardeChoisie);
        const okTexte = carte.textContent.toLowerCase().includes(texte);

        const afficher = okType && okGarde && okTexte;

        //nahiw les cartes eli mahomch fel recherche wala filtre
        carte.classList.toggle("d-none", !afficher);
        if (afficher) {
            nbVisibles++;
        }
    });

    if (msgVide) {
        msgVide.classList.toggle("d-none", nbVisibles > 0);
    }
}

recherche.addEventListener("input", filtrer);
filtreType.addEventListener("change", filtrer);
filtreGarde.addEventListener("change", filtrer);
filtrer();
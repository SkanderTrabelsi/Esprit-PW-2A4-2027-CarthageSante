//champs recherche et filtre
const recherche = document.getElementById("reservation-search");
const filtreStatut = document.getElementById("reservation-statut-filter");

//les lignes avec reservation
const lignes = document.querySelectorAll("tbody tr[data-statut]");

//filtrage par recherche et filtre
function filtrer() {
    const texte = recherche.value.trim().toLowerCase();
    const statutChoisi = filtreStatut.value;

    lignes.forEach(function (ligne) {
        const okStatut = (statutChoisi === "all" || ligne.dataset.statut === statutChoisi);
        const okTexte = ligne.textContent.toLowerCase().includes(texte);

        //nahiw les tr eli mahomch fel recherche wala filtre
        ligne.classList.toggle("d-none", !(okStatut && okTexte));
    });
}

recherche.addEventListener("input", filtrer);
filtreStatut.addEventListener("change", filtrer);
filtrer();
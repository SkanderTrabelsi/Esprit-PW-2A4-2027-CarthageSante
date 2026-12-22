//champs recherche et filtres
const recherche = document.getElementById("ticket-search");
const filtreStatut = document.getElementById("ticket-statut-filter");
const filtreAssigne = document.getElementById("ticket-assigne-filter");

//les ligne avec ticket
const lignes = document.querySelectorAll("tbody tr[data-statut]");

//filtrage par recherche et filtres
function filtrer() {
    const texte = recherche.value.trim().toLowerCase();
    const statutChoisi = filtreStatut.value;
    const assigneChoisi = filtreAssigne.value;

    lignes.forEach(function (ligne) {
        const okStatut = (statutChoisi === "all" || ligne.dataset.statut === statutChoisi);
        const okAssigne = (assigneChoisi === "all" || ligne.dataset.assigne === assigneChoisi);
        const okTexte = ligne.textContent.toLowerCase().includes(texte);

        //nahiw les tr eli mahomch fel recherche wala filtre
        ligne.classList.toggle("d-none", !(okStatut && okAssigne && okTexte));
    });
}

recherche.addEventListener("input", filtrer);
filtreStatut.addEventListener("change", filtrer);
filtreAssigne.addEventListener("change", filtrer);
filtrer();
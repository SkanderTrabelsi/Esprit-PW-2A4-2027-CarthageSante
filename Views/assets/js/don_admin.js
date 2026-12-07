//listes admin du don de sang : recherche + filtre statut + modal de suppression
const recherche = document.getElementById("don-search");
const filtreStatut = document.getElementById("don-statut-filter");
const filtreCampagne = document.getElementById("don-campagne-filter"); // seulement sur la liste des inscriptions

const lignes = document.querySelectorAll("tbody tr[data-statut]");

const modalSuppr = document.getElementById("modal-delete-don");
const champId = document.getElementById("id-supprimer");
const champNom = document.getElementById("nom-supprimer");

function filtrer() {
    const texte = recherche.value.trim().toLowerCase();
    const statutChoisi = filtreStatut.value;

    lignes.forEach(function (ligne) {
        const okStatut = (statutChoisi === "all" || ligne.dataset.statut === statutChoisi);
        const okTexte = ligne.textContent.toLowerCase().includes(texte);
        ligne.classList.toggle("d-none", !(okStatut && okTexte));
    });
}

//le filtre campagne recharge la page avec ?campagne=ID
if (filtreCampagne) {
    filtreCampagne.addEventListener("change", function () {
        window.location.href = "liste_inscriptions_don.php" + (filtreCampagne.value ? "?campagne=" + filtreCampagne.value : "");
    });
}

//nabathou el id a supprimer lel modal
modalSuppr.addEventListener("show.bs.modal", function (event) {
    const bouton = event.relatedTarget;
    champId.value = bouton.dataset.id;
    champNom.textContent = bouton.dataset.nom;
});

recherche.addEventListener("input", filtrer);
filtreStatut.addEventListener("change", filtrer);
filtrer();

const rechercheMed = document.getElementById("recherche-med");
const filtreCategorie = document.getElementById("filtre-categorie");
const cartesMedicament = document.querySelectorAll(".carte-medicament");
const msgAucunResultat = document.getElementById("aucun-resultat");

function filtrer() {
    const texte = (rechercheMed?.value || "").trim().toLowerCase().replaceAll(" ", "");
    const categorieChoisie = filtreCategorie?.value || "all";
    let nbVisibles = 0;

    cartesMedicament.forEach(function (carte) {
        const nomMed = (carte.dataset.nom || "").toLowerCase().replaceAll(" ", "");
        const catMed = (carte.dataset.cat || "").toLowerCase().replaceAll(" ", "");
        const catBrute = carte.dataset.cat || "";

        const okTexte = texte === "" || nomMed.includes(texte) || catMed.includes(texte);
        const okCategorie = categorieChoisie === "all" || catBrute === categorieChoisie;
        const visible = okTexte && okCategorie;

        carte.classList.toggle("d-none", !visible);
        if (visible) {
            nbVisibles++;
        }
    });

    msgAucunResultat.classList.toggle("d-none", nbVisibles > 0);
    
}


rechercheMed.addEventListener("input", filtrer);
filtreCategorie.addEventListener("change", filtrer);
filtrer();
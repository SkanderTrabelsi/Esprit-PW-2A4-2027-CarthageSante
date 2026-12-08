//recherche + filtre par ville sur la liste des campagnes (front)
const recherche = document.getElementById("don-recherche");
const filtreVille = document.getElementById("don-ville");
const cartes = document.querySelectorAll(".don-item");
const msgVide = document.getElementById("don-vide");

function filtrer() {
    const texte = recherche.value.trim().toLowerCase();
    const ville = filtreVille.value;
    let visibles = 0;

    cartes.forEach(function (carte) {
        const okVille = (ville === "all" || carte.dataset.ville === ville);
        const okTexte = carte.textContent.toLowerCase().includes(texte);
        const ok = okVille && okTexte;
        carte.classList.toggle("d-none", !ok);
        if (ok) visibles++;
    });

    //message si aucune campagne ne correspond
    msgVide.classList.toggle("d-none", visibles > 0);
}

recherche.addEventListener("input", filtrer);
filtreVille.addEventListener("change", filtrer);
filtrer();

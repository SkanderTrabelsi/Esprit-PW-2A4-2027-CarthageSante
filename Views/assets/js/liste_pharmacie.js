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

//les plus proches en premier, quand on connait la position du client
const grille = document.querySelector(".doctors-grid");

function trierParDistance(pos) {
    if (!grille) {
        return;
    }
    const liste = Array.from(cartes);

    liste.forEach(function (carte) {
        const lat = parseFloat(carte.dataset.lat);
        const lng = parseFloat(carte.dataset.lng);
        if (isNaN(lat) || isNaN(lng)) {
            carte.dataset.distance = "";
            return;
        }
        const distance = positionClient.distanceKm(pos.lat, pos.lng, lat, lng);
        carte.dataset.distance = distance;

        //ligne "A x km de vous" dans la carte (creee une seule fois)
        let ligne = carte.querySelector(".distance-ligne");
        if (!ligne) {
            ligne = document.createElement("div");
            ligne.className = "experience-info distance-ligne";
            carte.querySelector(".doctor-details").appendChild(ligne);
        }
        ligne.textContent = "À " + distance.toFixed(1).replace(".", ",") + " km de vous";
    });

    //les cartes sans coordonnees passent a la fin
    liste.sort(function (a, b) {
        const da = a.dataset.distance === "" ? Infinity : Number(a.dataset.distance);
        const db = b.dataset.distance === "" ? Infinity : Number(b.dataset.distance);
        if (da === db) {
            return 0;
        }
        return da < db ? -1 : 1;
    });

    //appendChild deplace la carte : on les remet dans le nouvel ordre
    liste.forEach(function (carte) {
        grille.appendChild(carte);
    });
}

if (typeof positionClient !== "undefined") {
    positionClient.surPosition(trierParDistance);
}
//bouton "Trier par distance" : visible seulement si la position manque
const boutonProche = document.getElementById("btn-proche");

if (boutonProche && typeof positionClient !== "undefined") {
    positionClient.surPosition(function () {
        boutonProche.classList.add("d-none");
    });
    positionClient.surRefus(function () {
        boutonProche.classList.remove("d-none");
    });
    boutonProche.addEventListener("click", function () {
        positionClient.demander();
    });
}
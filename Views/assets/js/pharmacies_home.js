const boutonPosition = document.getElementById("btn-position");
const zoneListe = document.getElementById("pharmacies-liste");
const message = document.getElementById("pharmacies-message");

//adresse qui repond avec les cartes ("index.php", ou "pharmacies_proches.php" si tu as garde le fichier a part)
const adresseReponse = "index.php";

//seulement sur la page d'accueil, et si position.js est charge
if (boutonPosition && zoneListe && message && typeof positionClient !== "undefined") {
    //si la fenetre d'autorisation reste ignoree, on affiche le bouton apres 12 secondes
    const delaiBouton = setTimeout(function () {
        boutonPosition.classList.remove("d-none");
    }, 12000);

    //envoyer la position au serveur (POST) et remplacer les cartes par la reponse
    //la position n'est ni enregistree, ni ecrite dans l'adresse de la page
    async function chargerProches(pos) {
        try {
            const donnees = new URLSearchParams();
            donnees.append("lat", pos.lat);
            donnees.append("lng", pos.lng);

            const reponse = await fetch(adresseReponse, { method: "POST", body: donnees });
            zoneListe.innerHTML = await reponse.text();
            message.textContent = "Les pharmacies ouvertes les plus proches de vous";
        } catch (erreur) {
            message.textContent = "Impossible de charger les pharmacies pour le moment.";
        }
    }

    //des que la position est connue (deja partagee, ou acceptee a l'ouverture du site)
    positionClient.surPosition(function (pos) {
        clearTimeout(delaiBouton);
        boutonPosition.classList.add("d-none");
        message.textContent = "Recherche des pharmacies proches de vous...";
        chargerProches(pos);
    });

    //position refusee ou impossible : le bouton permet de reessayer
    positionClient.surRefus(function (code) {
        clearTimeout(delaiBouton);
        boutonPosition.classList.remove("d-none");
        if (code === 1) {
            message.textContent = "Localisation désactivée : autorisez-la dans les paramètres du navigateur pour voir les pharmacies les plus proches. Voici celles ouvertes en ce moment.";
        } else {
            message.textContent = "Votre position est introuvable pour le moment. Voici les pharmacies ouvertes en ce moment.";
        }
    });

    boutonPosition.addEventListener("click", function () {
        positionClient.demander();
    });
}
const zoneCarte = document.getElementById("carte");

//ken fel page carte, w idha ken leaflet est charge
if (zoneCarte && typeof L !== "undefined") {
    const donnees = JSON.parse(zoneCarte.dataset.points);
    const message = document.getElementById("carte-message");
    const boutonLocaliser = document.getElementById("btn-localiser");
    let maPosition = null;
    let marqueurMoi = null;

    //par def el carte centre ala tunis :)
    const carte = L.map("carte").setView([36.8065, 10.1815], 11);
    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>'
    }).addTo(carte);

    //namlou tandhifa lel text bech ikoun compatible lel html
    function echapper(texte) {
        return String(texte ?? "").replace(/[&<>"']/g, function (caractere) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[caractere];
        });
    }

    //el icon el mdawer mta kol pos
    function iconeMarqueur(classe, nomIcone) {
        return L.divIcon({
            className: "",
            html: '<div class="marqueur ' + classe + '"><i class="bi ' + nomIcone + '" aria-hidden="true"></i></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -18]
        });
    }

    //la ligne "A x km de vous"
    function ligneDistance(lat, lng) {
        if (!maPosition) {
            return "";
        }
        const distance = positionClient.distanceKm(maPosition.lat, maPosition.lng, lat, lng);
        return '<p><i class="bi bi-signpost-2 me-1" aria-hidden="true"></i>À ' + distance.toFixed(1).replace(".", ",") + " km de vous</p>";
    }

    //ouverte (true), fermee (false) ou horaires non precises (null)
    function etatPharmacie(ouverte) {
        if (ouverte === true) {
            return { classe: "m-ouverte", texte: "Ouverte maintenant", badge: "bg-success" };
        }
        if (ouverte === false) {
            return { classe: "m-fermee", texte: "Fermée", badge: "bg-danger" };
        }
        return { classe: "m-inconnue", texte: "Horaires non précisés", badge: "bg-secondary" };
    }

    //el pop up d'une pharmacie
    function popupPharmacie(p) {
        const etat = etatPharmacie(p.ouverte);
        let html = '<div class="carte-popup"><h3>' + echapper(p.nom) + "</h3>";
        html += '<p><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>' + echapper(p.adresse) + "</p>";
        html += '<p><i class="bi bi-clock me-1" aria-hidden="true"></i>' + echapper(p.horaires) + "</p>";
        html += '<p><span class="badge ' + etat.badge + '">' + etat.texte + "</span>";
        if (p.garde) {
            html += ' <span class="badge bg-warning text-dark">De garde</span>';
        }
        html += "</p>";
        html += ligneDistance(p.lat, p.lng);
        html += '<p><a href="pharmacie.php?id=' + p.id + '">Voir le catalogue</a> · ';
        html += '<a href="https://www.google.com/maps/dir/?api=1&destination=' + p.lat + "," + p.lng + '" target="_blank" rel="noopener noreferrer">Itinéraire</a></p></div>';
        return html;
    }

    //les pharmacies
    const couchePharmacies = L.layerGroup().addTo(carte);
    donnees.pharmacies.forEach(function (p) {
        const marqueur = L.marker([p.lat, p.lng], { icon: iconeMarqueur(etatPharmacie(p.ouverte).classe, "bi-capsule") });
        //une fonction : le contenu est recalcule a chaque ouverture (la distance depend de la position)
        marqueur.bindPopup(function () {
            return popupPharmacie(p);
        });
        couchePharmacies.addLayer(marqueur);
    });

    //la position du client (position.js)
    if (typeof positionClient !== "undefined") {
        positionClient.surPosition(function (pos) {
            maPosition = pos;
            if (marqueurMoi) {
                carte.removeLayer(marqueurMoi);
            }
            marqueurMoi = L.marker([pos.lat, pos.lng], { icon: iconeMarqueur("m-moi", "bi-person-fill"), zIndexOffset: 1000 })
                .addTo(carte)
                .bindPopup("Vous êtes ici");
            const dansTunisie = pos.lat >= 30 && pos.lat <= 38 && pos.lng >= 7 && pos.lng <= 12;
            if (dansTunisie) {
                carte.setView([pos.lat, pos.lng], 13);
                message.textContent = "Votre position est affichée sur la carte.";
            } else {
                message.textContent = "Votre position est en dehors de la Tunisie : la carte reste centrée sur Tunis.";
            }
        });

        positionClient.surRefus(function (code) {
            if (code === 1) {
                message.textContent = "Localisation désactivée : autorisez-la dans les paramètres du navigateur pour vous voir sur la carte.";
            } else {
                message.textContent = "Votre position est introuvable pour le moment.";
            }
        });

        //bouton "Me localiser" : recentrer si on a la position, meknech nawdou ne5dhouha
        boutonLocaliser.addEventListener("click", function () {
            if (maPosition) {
                carte.setView([maPosition.lat, maPosition.lng], 14);
            } else {
                positionClient.demander();
            }
        });
    }
}
const zoneCarte = document.getElementById("carte");

//seulement sur la page carte, et si leaflet est charge
if (zoneCarte && typeof L !== "undefined") {
    const donnees = JSON.parse(zoneCarte.dataset.points);
    //pharmacie a montrer en priorite (on arrive depuis le bouton "Voir sur la carte")
    const idCible = Number(zoneCarte.dataset.pharmacie) || 0;
        //medecin a montrer en priorite (bouton "Voir sur la carte" de la page medecins)
    const idMedecinCible = Number(zoneCarte.dataset.medecin) || 0;
    const message = document.getElementById("carte-message");
    const boutonLocaliser = document.getElementById("btn-localiser");
    const boutonTout = document.getElementById("btn-tout");
    const caseOuvertes = document.getElementById("filtre-ouvertes");
    let maPosition = null;
    let marqueurMoi = null;

    //la carte (centree sur tunis) et le fond openstreetmap
    const carte = L.map("carte").setView([36.8065, 10.1815], 11);
    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>'
    }).addTo(carte);

    //echapper le texte qui vient de la base avant de le mettre dans une fenetre d'information
    function echapper(texte) {
        return String(texte ?? "").replace(/[&<>"']/g, function (caractere) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[caractere];
        });
    }

    //marqueur rond : une classe de couleur (m-ouverte...) et une icone bootstrap
    function iconeMarqueur(classe, nomIcone) {
        return L.divIcon({
            className: "",
            html: '<div class="marqueur ' + classe + '"><i class="bi ' + nomIcone + '" aria-hidden="true"></i></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -18]
        });
    }

    //la ligne "A x km de vous", seulement si on connait la position
    function ligneDistance(lat, lng) {
        if (!maPosition) {
            return "";
        }
        const distance = positionClient.distanceKm(maPosition.lat, maPosition.lng, lat, lng);
        return '<p><i class="bi bi-signpost-2 me-1" aria-hidden="true"></i>À ' + distance.toFixed(1).replace(".", ",") + " km de vous</p>";
    }

    //lien "Itineraire" vers google maps
    function lienItineraire(lat, lng) {
        return '<a href="https://www.google.com/maps/dir/?api=1&amp;destination=' + lat + "," + lng + '" target="_blank" rel="noopener noreferrer">Itinéraire</a>';
    }

    //=========== PHARMACIES ===========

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
        html += '<p><a href="pharmacie.php?id=' + p.id + '">Voir le catalogue</a> · ' + lienItineraire(p.lat, p.lng) + "</p></div>";
        return html;
    }

    const couchePharmacies = L.layerGroup().addTo(carte);
    const marqueursPharmacies = [];
    donnees.pharmacies.forEach(function (p) {
        const marqueur = L.marker([p.lat, p.lng], { icon: iconeMarqueur(etatPharmacie(p.ouverte).classe, "bi-capsule") });
        //une fonction : le contenu est recalcule a chaque ouverture (la distance depend de la position)
        marqueur.bindPopup(function () {
            return popupPharmacie(p);
        });
        marqueursPharmacies.push({ id: p.id, marqueur: marqueur, ouverte: p.ouverte, lat: p.lat, lng: p.lng });
                
    });

    //affiche toutes les pharmacies, ou seulement les ouvertes si la case est cochee
    function majPharmacies() {
        const seulementOuvertes = caseOuvertes.checked;
        couchePharmacies.clearLayers();
        marqueursPharmacies.forEach(function (x) {
            if (!seulementOuvertes || x.ouverte === true) {
                couchePharmacies.addLayer(x.marqueur);
            }
        });
    }
    majPharmacies();
    //on arrive depuis "Voir sur la carte" : on zoome sur la pharmacie et on ouvre sa fenetre
    if (idCible > 0) {
        const cible = marqueursPharmacies.find(function (x) {
            return x.id === idCible;
        });
        if (cible) {
            carte.setView([cible.lat, cible.lng], 16);
            cible.marqueur.openPopup();
        }
    }

    //=========== MEDECINS ===========

    function popupMedecin(m) {
        let html = '<div class="carte-popup"><h3>Dr. ' + echapper(m.nom) + "</h3>";
        html += '<p><span class="badge bg-primary">' + echapper(m.specialite) + "</span>";
        if (m.teleconsultation) {
            html += ' <span class="badge bg-info text-dark">Téléconsultation</span>';
        }
        html += "</p>";
        html += '<p><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>' + echapper(m.adresse || "Adresse non précisée") + "</p>";
        html += '<p><i class="bi bi-clock me-1" aria-hidden="true"></i>' + echapper(m.horaires || "Horaires non précisés") + "</p>";
        html += ligneDistance(m.lat, m.lng);
        html += '<p><a href="' + echapper(m.lien) + '">Réserver</a> · ' + lienItineraire(m.lat, m.lng) + "</p></div>";
        return html;
    }

    const coucheMedecins = L.layerGroup().addTo(carte);
        donnees.medecins.forEach(function (m) {
        const marqueur = L.marker([m.lat, m.lng], { icon: iconeMarqueur("m-medecin", "bi-heart-pulse") });
        marqueur.bindPopup(function () {
            return popupMedecin(m);
        });
        coucheMedecins.addLayer(marqueur);
        //on arrive depuis "Voir sur la carte" : on zoome sur le medecin et on ouvre sa fenetre
        if (idMedecinCible > 0 && m.id === idMedecinCible) {
            carte.setView([m.lat, m.lng], 16);
            marqueur.openPopup();
        }
    });

    //=========== CAMPAGNES DE DON DE SANG ===========

    function popupCampagne(c) {
        let html = '<div class="carte-popup"><h3>' + echapper(c.titre) + "</h3>";
        html += '<p><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>' + echapper(c.lieu) + "</p>";
        html += '<p><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>' + echapper(c.date) + " · " + echapper(c.heures) + "</p>";
        html += "<p>" + c.restantes + " place(s) restante(s)</p>";
        html += ligneDistance(c.lat, c.lng);
        html += "<p>";
        if (c.etat === "ouvert") {
            html += '<a href="inscription_don.php?id_campagne=' + c.id + '">S\'inscrire</a>';
        } else if (c.etat === "inscrit") {
            html += '<span class="badge bg-success">Déjà inscrit(e)</span>';
        } else if (c.etat === "complet") {
            html += '<span class="badge bg-danger">Complet</span>';
        } else {
            html += '<a href="login.php">Se connecter pour s\'inscrire</a>';
        }
        html += " · " + lienItineraire(c.lat, c.lng) + "</p></div>";
        return html;
    }

    const coucheDons = L.layerGroup().addTo(carte);
    donnees.campagnes.forEach(function (c) {
        const marqueur = L.marker([c.lat, c.lng], { icon: iconeMarqueur("m-don", "bi-droplet-half") });
        marqueur.bindPopup(function () {
            return popupCampagne(c);
        });
        coucheDons.addLayer(marqueur);
    });

    //=========== FILTRES ET BOUTONS ===========

    //afficher ou cacher un type de points
    function basculer(couche, visible) {
        if (visible) {
            carte.addLayer(couche);
        } else {
            carte.removeLayer(couche);
        }
    }

    document.getElementById("filtre-pharmacies").addEventListener("change", function () {
        basculer(couchePharmacies, this.checked);
    });
    document.getElementById("filtre-medecins").addEventListener("change", function () {
        basculer(coucheMedecins, this.checked);
    });
    document.getElementById("filtre-dons").addEventListener("change", function () {
        basculer(coucheDons, this.checked);
    });
    caseOuvertes.addEventListener("change", majPharmacies);

    //"Tout afficher" : zoomer pour voir tous les points visibles (toute la tunisie)
    boutonTout.addEventListener("click", function () {
        const marqueurs = [];
        [couchePharmacies, coucheMedecins, coucheDons].forEach(function (couche) {
            if (carte.hasLayer(couche)) {
                couche.eachLayer(function (marqueur) {
                    marqueurs.push(marqueur);
                });
            }
        });
        if (marqueurs.length > 0) {
            carte.fitBounds(L.featureGroup(marqueurs).getBounds(), { padding: [40, 40] });
        }
    });

    //=========== POSITION DU CLIENT (position.js, rien n'est envoye au serveur) ===========

    if (typeof positionClient !== "undefined") {
        positionClient.surPosition(function (pos) {
            maPosition = pos;
            if (marqueurMoi) {
                carte.removeLayer(marqueurMoi);
            }
            marqueurMoi = L.marker([pos.lat, pos.lng], { icon: iconeMarqueur("m-moi", "bi-person-fill"), zIndexOffset: 1000 })
                .addTo(carte)
                .bindPopup("Vous êtes ici");

            //on ne recentre que si le client est en tunisie
            const dansTunisie = pos.lat >= 30 && pos.lat <= 38 && pos.lng >= 7 && pos.lng <= 12;
            if (dansTunisie) {
                //si on est venu voir une pharmacie precise, on ne bouge pas la carte
                if (idCible === 0 && idMedecinCible === 0) {
                    carte.setView([pos.lat, pos.lng], 13);
                }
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

        //bouton "Me localiser" : recentrer si on a la position, sinon la redemander
        boutonLocaliser.addEventListener("click", function () {
            if (maPosition) {
                carte.setView([maPosition.lat, maPosition.lng], 14);
            } else {
                positionClient.demander();
            }
        });
    }
}
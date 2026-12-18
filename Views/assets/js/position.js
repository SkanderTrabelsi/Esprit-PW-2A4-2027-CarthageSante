//position du client : demandee une seule fois pour tout le site, gardee dans le navigateur
(function () {
    const CLE_POSITION = "position-client";
    const CLE_DEMANDEE = "position-demandee";
    const DUREE_VALIDE = 5 * 60 * 1000;      //une position reste valable 5 minutes

    let courante = null;
    let dernierRefus = null;
    const abonnesPosition = [];
    const abonnesRefus = [];

    //position deja connue et encore recente ?
    function lireMemoire() {
        try {
            const texte = sessionStorage.getItem(CLE_POSITION);
            if (!texte) {
                return null;
            }
            const pos = JSON.parse(texte);
            if (Date.now() - pos.t > DUREE_VALIDE) {
                return null;
            }
            return pos;
        } catch (erreur) {
            return null;
        }
    }

    //prevenir les scripts des pages qui attendent la position
    function annoncerPosition(pos) {
        courante = pos;
        abonnesPosition.forEach(function (fonction) {
            fonction(pos);
        });
    }

    function annoncerRefus(code) {
        dernierRefus = code;
        abonnesRefus.forEach(function (fonction) {
            fonction(code);
        });
    }

    //demander la position au navigateur (la 1ere fois, il affiche la fenetre d'autorisation)
    function demander() {
        if (!navigator.geolocation) {
            annoncerRefus(0);
            return;
        }
        navigator.geolocation.getCurrentPosition(
            function (p) {
                const pos = { lat: p.coords.latitude, lng: p.coords.longitude, t: Date.now() };
                try {
                    sessionStorage.setItem(CLE_POSITION, JSON.stringify(pos));
                } catch (erreur) {
                    //stockage indisponible : la position reste en memoire pour cette page
                }
                annoncerPosition(pos);
            },
            function (erreur) {
                annoncerRefus(erreur.code);
            },
            //position precise, jamais une ancienne position gardee en memoire
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    //distance en km entre deux points (meme formule que distanceKm de pharmacieC.php)
    function distanceKm(lat1, lon1, lat2, lon2) {
        const rayon = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2
            + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
        return rayon * 2 * Math.asin(Math.sqrt(a));
    }

    //ce que les scripts des pages utilisent
    window.positionClient = {
        surPosition: function (fonction) {
            abonnesPosition.push(fonction);
            if (courante) {
                fonction(courante);
            }
        },
        surRefus: function (fonction) {
            abonnesRefus.push(fonction);
            if (dernierRefus !== null) {
                fonction(dernierRefus);
            }
        },
        demander: demander,
        distanceKm: distanceKm
    };

    //au chargement de chaque page
    const memoire = lireMemoire();
    if (memoire) {
        //on vient d'une autre page du site : pas besoin de redemander
        courante = memoire;
    } else if (navigator.permissions) {
        navigator.permissions.query({ name: "geolocation" }).then(function (etat) {
            if (etat.state === "granted") {
                demander();                                    //deja autorise : sans fenetre
            } else if (etat.state === "prompt" && !sessionStorage.getItem(CLE_DEMANDEE)) {
                sessionStorage.setItem(CLE_DEMANDEE, "1");     //une seule fois par visite
                demander();                                    //affiche la fenetre d'autorisation
            } else {
                annoncerRefus(1);
            }
        });
    } else if (!sessionStorage.getItem(CLE_DEMANDEE)) {
        sessionStorage.setItem(CLE_DEMANDEE, "1");
        demander();
    }
})();
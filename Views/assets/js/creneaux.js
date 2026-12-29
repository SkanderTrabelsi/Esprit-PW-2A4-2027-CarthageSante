// ============ CRENEAUX DE 45 MIN (anti double reservation) ============
(function () {
    var selMedecin = document.getElementById('id_medecin');
    var jour = document.getElementById('jour');
    var zone = document.getElementById('creneaux');
    var cache = document.getElementById('date_rendez_vous');   // champ envoye au serveur
    if (!selMedecin || !jour || !zone || !cache) { return; }

    // on ne peut pas choisir un jour passe
    var aujourdhui = new Date();
    jour.min = aujourdhui.getFullYear() + '-' +
        String(aujourdhui.getMonth() + 1).padStart(2, '0') + '-' +
        String(aujourdhui.getDate()).padStart(2, '0');

    // creneau deja choisi (cas de la modification), ex : "2026-12-10T09:45"
    var choisi = cache.value;

    // 1) demander les creneaux au serveur
    function charger() {
        if (selMedecin.value === '' || jour.value === '') {
            zone.textContent = 'Choisissez un médecin et un jour.';
            cache.value = '';
            return;
        }
        var url = 'creneaux.php?id_medecin=' + encodeURIComponent(selMedecin.value) +
            '&date=' + encodeURIComponent(jour.value) +
            '&exclude=' + encodeURIComponent(zone.dataset.exclude);

        fetch(url)
            .then(function (r) { return r.json(); })
            .then(afficher)
            .catch(function () { zone.textContent = 'Erreur de chargement des créneaux.'; });
    }

    // 2) dessiner les boutons : libre = cliquable, pris = grise et desactive
    function afficher(liste) {
        zone.innerHTML = '';
        if (liste.length === 0) {
            zone.textContent = "Aucun créneau : le médecin ne travaille pas ce jour-là.";
            cache.value = '';
            return;
        }
        liste.forEach(function (c) {
            var bouton = document.createElement('button');
            bouton.type = 'button';
            bouton.textContent = c.heure;

            if (!c.libre) {
                bouton.className = 'btn btn-sm btn-secondary';
                bouton.disabled = true;                 // pas cliquable
                bouton.title = 'Indisponible';
            } else {
                bouton.className = 'btn btn-sm btn-carthage-outline';
                if (choisi === jour.value + 'T' + c.heure) {
                    bouton.className = 'btn btn-sm btn-carthage';   // deja choisi
                    cache.value = choisi;
                }
                bouton.addEventListener('click', function () {
                    choisi = jour.value + 'T' + c.heure;
                    cache.value = choisi;
                    // un seul bouton "actif" a la fois
                    zone.querySelectorAll('button:not(:disabled)').forEach(function (b) {
                        b.className = 'btn btn-sm btn-carthage-outline';
                    });
                    bouton.className = 'btn btn-sm btn-carthage';
                });
            }
            zone.appendChild(bouton);
        });
        // si l'ancien choix n'existe pas dans cette liste, on vide le champ
        if (cache.value !== '' && cache.value.substring(0, 10) !== jour.value) { cache.value = ''; }
    }

    // 3) recharger quand le medecin ou le jour change
    selMedecin.addEventListener('change', function () { choisi = ''; cache.value = ''; charger(); });
    jour.addEventListener('change', function () { choisi = ''; cache.value = ''; charger(); });

    charger();   // au chargement de la page (utile pour la modification)
})();
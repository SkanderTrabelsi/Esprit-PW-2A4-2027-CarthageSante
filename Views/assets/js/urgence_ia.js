// ============ METIER 28 : suggestion du niveau d'urgence (IA) ============
// Quand le patient decrit ses symptomes, on demande a urgence_ia.php (Python) un niveau propose.
// C'est seulement une SUGGESTION : le patient decide avec le bouton "Appliquer".
(function () {
    var champ = document.getElementById('description_symptomes');
    var niveau = document.getElementById('niveau_urgence');
    if (!champ || !niveau) { return; }

    var noms = { faible: 'Faible', moyen: 'Moyen', eleve: 'Élevé' };
    var derniere = '';        // dernier texte analyse (on n'envoie pas deux fois le meme)
    var minuteur = null;

    // zone d'affichage juste sous la zone de texte
    var zone = document.createElement('div');
    zone.className = 'form-text mt-2';
    champ.parentNode.appendChild(zone);

    function demander() {
        var texte = champ.value.trim();
        if (texte.length < 15 || texte === derniere) { return; }
        derniere = texte;
        zone.textContent = 'Analyse des symptômes...';

        var donnees = new FormData();
        donnees.append('symptomes', texte);
        fetch('urgence_ia.php', { method: 'POST', body: donnees })
            .then(function (r) { return r.json(); })
            .then(afficher)
            .catch(function () { zone.textContent = ''; });
    }

    function afficher(r) {
        zone.textContent = '';
        if (!r || r.erreur || !noms[r.niveau]) { return; }

        var texte = document.createElement('span');
                var precision = ' (signe de gravité détecté)';
        if (r.source === 'modele') { precision = ' (confiance ' + Math.round(r.confiance * 100) + ' %)'; }
        if (r.source === 'doute') { precision = ' (cas incertain : niveau prudent)'; }
        texte.textContent = 'Suggestion : urgence ' + noms[r.niveau].toLowerCase() + precision + ' ';
        zone.appendChild(texte);

        if (niveau.value !== r.niveau) {
            var bouton = document.createElement('button');
            bouton.type = 'button';
            bouton.className = 'btn btn-sm btn-carthage-outline';
            bouton.textContent = 'Appliquer';
            bouton.addEventListener('click', function () {
                niveau.value = r.niveau;
                niveau.dispatchEvent(new Event('change'));
                zone.textContent = 'Niveau d\'urgence mis à « ' + noms[r.niveau] + ' ».';
            });
            zone.appendChild(bouton);
        }

        if (r.niveau === 'eleve') {
            var alerte = document.createElement('div');
            alerte.className = 'text-danger mt-1';
            alerte.textContent = 'En cas d\'urgence vitale, n\'attendez pas un rendez-vous : appelez le SAMU (190).';
            zone.appendChild(alerte);
        }
    }

    // on demande la suggestion 1,2 s apres la fin de la frappe, ou quand le patient quitte la zone
    champ.addEventListener('input', function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(demander, 1200);
    });
    champ.addEventListener('blur', demander);
})();
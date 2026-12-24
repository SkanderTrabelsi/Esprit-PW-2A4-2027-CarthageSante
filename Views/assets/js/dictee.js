// ============ METIER 29 : dictee vocale de l'ordonnance (Web Speech API) ============
// Fonctionne dans Chrome / Edge, sans serveur. Le medecin clique sur "Dicter" puis parle.
// Commandes vocales : "virgule", "point", "deux points", "point virgule", "a la ligne".
(function () {
    var Reconnaissance = window.SpeechRecognition || window.webkitSpeechRecognition;
    var champs = ['diagnostic', 'contenu', 'bilan_demande', 'description_symptomes'];   // les champs absents de la page sont ignores
    var actif = null;   // { reco, champ, bouton } : une seule dictee a la fois

    // transforme les mots "virgule", "point"... en ponctuation
    function appliquerCommandes(texte) {
        return texte
            .replace(/(^|\s)(?:à|a) la ligne(?=\s|$)/gi, '\n')     // \b ne marche pas avec la lettre "à"
            .replace(/\bpoint[- ]virgule\b/gi, ';')
            .replace(/\bdeux[- ]points\b/gi, ':')
            .replace(/\bpoint d'interrogation\b/gi, '?')
            .replace(/\bvirgule\b/gi, ',')
            .replace(/\bpoint\b/gi, '.')
            .replace(/\s+([.,:;?])/g, '$1')
            .replace(/ *\n */g, '\n');
    }

    function arreter() {
        if (!actif) { return; }
        var a = actif;
        actif = null;                       // avant stop() : onend ne relancera pas
        try { a.reco.stop(); } catch (e) { }
        a.bouton.classList.remove('btn-danger');
        a.bouton.classList.add('btn-carthage-outline');
        a.bouton.textContent = '🎤 Dicter';
    }

    function demarrer(champ, bouton) {
        arreter();
        var reco = new Reconnaissance();
        reco.lang = 'fr-FR';
        reco.continuous = true;
        reco.interimResults = true;      // on voit le texte pendant qu'on parle

        var base = champ.value;          // texte deja present avant la dictee
        var final = '';                  // texte reconnu et valide
        function coller(provisoire) {
            var separateur = (base !== '' && !/\s$/.test(base)) ? ' ' : '';
            champ.value = base + separateur + final + provisoire;
            // le texte est ecrit par le script : on previent les autres scripts (controle de saisie, suggestion d'urgence)
            champ.dispatchEvent(new Event('input', { bubbles: true }));
        }

        reco.onresult = function (evenement) {
            var provisoire = '';
            for (var i = evenement.resultIndex; i < evenement.results.length; i++) {
                var morceau = evenement.results[i][0].transcript;
                if (evenement.results[i].isFinal) { final += appliquerCommandes(morceau.trim()) + ' '; }
                else { provisoire += morceau; }
            }
            coller(provisoire);
        };
        reco.onerror = function (evenement) {
            if (evenement.error === 'not-allowed' || evenement.error === 'service-not-allowed') {
                alert('Le micro est refusé : autorisez-le dans la barre d\'adresse du navigateur.');
                arreter();
            }
        };
        // Chrome coupe l'ecoute apres un silence : on relance tant que le medecin n'a pas clique sur "Arreter"
        reco.onend = function () {
            if (actif && actif.reco === reco) {
                base = champ.value;
                final = '';
                try { reco.start(); } catch (e) { arreter(); }
            }
        };

        actif = { reco: reco, champ: champ, bouton: bouton };
        bouton.classList.remove('btn-carthage-outline');
        bouton.classList.add('btn-danger');
        bouton.textContent = '⏹ Arrêter';
        reco.start();
    }

    // un bouton "Dicter" sous chaque zone de texte
    champs.forEach(function (id) {
        var champ = document.getElementById(id);
        if (!champ) { return; }
        var aide = document.createElement('div');
        aide.className = 'mt-1';

        if (!Reconnaissance) {
            aide.className += ' form-text';
            aide.textContent = 'Dictée vocale disponible avec Google Chrome ou Microsoft Edge.';
            champ.parentNode.appendChild(aide);
            return;
        }
        var bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = 'btn btn-sm btn-carthage-outline';
        bouton.textContent = '🎤 Dicter';
        bouton.addEventListener('click', function () {
            if (actif && actif.champ === champ) { arreter(); } else { demarrer(champ, bouton); }
        });
        aide.appendChild(bouton);
        champ.parentNode.appendChild(aide);
    });

    // on coupe le micro quand le formulaire est envoye
        ['formOrdonnance', 'formRdv'].forEach(function (id) {
        var formulaire = document.getElementById(id);
        if (formulaire) { formulaire.addEventListener('submit', arreter); }
    });
})();
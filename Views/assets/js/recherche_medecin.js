// ============ RECHERCHE D'UN MEDECIN (nom, specialite, ville) ============
(function () {
    var champ = document.getElementById('recherche_medecin');
    var liste = document.getElementById('id_medecin');   // le <select>
    if (!champ || !liste) { return; }

    // 1) garder une copie de toutes les options
    var placeholder = null;   // l'option "-- Choisir un médecin --"
    var toutes = [];          // les options des medecins
    Array.prototype.slice.call(liste.options).forEach(function (o) {
        if (o.value === '') { placeholder = o; } else { toutes.push(o); }
    });
    var texteInitial = placeholder ? placeholder.textContent : '-- Choisir un médecin --';

    // 2) minuscules + sans accents : "Médecin" et "medecin" sont equivalents
    function normaliser(t) {
        return t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    // 3) filtrer : tous les mots tapes doivent se trouver dans l'option
    function filtrer() {
        var mots = normaliser(champ.value).split(/\s+/).filter(Boolean);
        var valeurAvant = liste.value;

        var trouves = toutes.filter(function (o) {
            var texte = normaliser(o.textContent);
            return mots.every(function (m) { return texte.indexOf(m) !== -1; });
        });

        // reconstruire la liste
        liste.innerHTML = '';
        if (placeholder) {
            if (mots.length === 0) {
                placeholder.textContent = texteInitial;
            } else if (trouves.length === 0) {
                placeholder.textContent = 'Aucun médecin trouvé';
            } else {
                placeholder.textContent = '-- ' + trouves.length + ' médecin(s) trouvé(s) --';
            }
            liste.appendChild(placeholder);
        }
        trouves.forEach(function (o) { liste.appendChild(o); });

        // garder le medecin deja choisi s'il est toujours dans la liste
        liste.value = trouves.some(function (o) { return o.value === valeurAvant; }) ? valeurAvant : '';

        // si le choix a change, prevenir les autres scripts (ex : chargement des creneaux)
        if (liste.value !== valeurAvant) {
            liste.dispatchEvent(new Event('change'));
        }
    }

    champ.addEventListener('input', filtrer);

    // la touche Entree dans la recherche ne doit pas envoyer le formulaire
    champ.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); }
    });
})();
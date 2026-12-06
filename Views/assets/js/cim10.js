// ============ API NLM ICD-10 : suggestions de diagnostic ============
document.addEventListener('DOMContentLoaded', function () {

    const champ = document.getElementById('recherche_cim');        // champ de recherche
    const liste = document.getElementById('suggestions_cim');      // zone des suggestions
    const diagnostic = document.getElementById('diagnostic');      // le textarea du formulaire
    if (!champ || !liste || !diagnostic) return;

    let minuteur = null;

    // ---------- Affiche un petit message dans la zone de suggestions ----------
    function message(texte) {
        liste.innerHTML = '';
        const div = document.createElement('div');
        div.className = 'list-group-item text-muted';
        div.textContent = texte;
        liste.appendChild(div);
    }

    // ---------- Affiche les suggestions (cliquables) ----------
    function afficher(resultats) {
        if (resultats.length === 0) {
            message('Aucun résultat.');
            return;
        }
        liste.innerHTML = '';
        resultats.forEach(function (r) {
            const ligne = r[0] + ' - ' + r[1];                     // ex : A15.0 - Tuberculosis of lung
            const bouton = document.createElement('button');
            bouton.type = 'button';
            bouton.className = 'list-group-item list-group-item-action';
            bouton.textContent = ligne;

            // clic : on ajoute la ligne dans le diagnostic
            bouton.addEventListener('click', function () {
                const actuel = diagnostic.value.trim();
                diagnostic.value = actuel === '' ? ligne : actuel + '\n' + ligne;
                diagnostic.dispatchEvent(new Event('input'));       // pour le controle de saisie
                liste.innerHTML = '';
                champ.value = '';
            });
            liste.appendChild(bouton);
        });
    }

    // ---------- Appel de l'API ----------
    function chercher(texte) {
        const url = 'https://clinicaltables.nlm.nih.gov/api/icd10cm/v3/search?sf=code,name&maxList=8&terms='
            + encodeURIComponent(texte);

        fetch(url)
            .then(function (reponse) { return reponse.json(); })
            // la reponse est un tableau : [total, codes, null, [[code, nom], ...]]
            .then(function (donnees) { afficher(donnees[3] || []); })
            .catch(function () { message('Service de suggestions indisponible.'); });
    }

    // ---------- A chaque frappe (on attend 300 ms pour ne pas appeler l'API a chaque lettre) ----------
    champ.addEventListener('input', function () {
        clearTimeout(minuteur);
        const texte = champ.value.trim();
        if (texte.length < 3) {
            liste.innerHTML = '';
            return;
        }
        minuteur = setTimeout(function () { chercher(texte); }, 300);
    });
});
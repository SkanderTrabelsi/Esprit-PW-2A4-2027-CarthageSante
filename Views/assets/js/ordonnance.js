// ============ CONTROLE DE SAISIE JS : formulaire d'ordonnance ============
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formOrdonnance');
    if (!form) return;   // cette page n'a pas le formulaire -> on ne fait rien

    // les champs du formulaire
    const diagnostic = document.getElementById('diagnostic');
    const contenu = document.getElementById('contenu');
    const bilan = document.getElementById('bilan_demande');

    // ---------- Affiche (ou efface) le message d'erreur sous un champ ----------
    function afficherErreur(champ, message) {
        let zone = champ.parentElement.querySelector('.erreur-js');
        if (!zone) {                                   // on cree la zone la 1ere fois
            zone = document.createElement('div');
            zone.className = 'erreur-js text-danger small mt-1';
            champ.parentElement.appendChild(zone);
        }
        zone.textContent = message;                    // message vide = erreur effacee
        champ.classList.toggle('is-invalid', message !== '');
        return message === '';                         // true si le champ est valide
    }

    // ---------- Verifie tous les champs, renvoie true si tout est bon ----------
    function verifier() {
        let ok = true;

        // 1) diagnostic : obligatoire, 3 caracteres minimum
        const diag = diagnostic.value.trim();
        let msgDiag = '';
        if (diag === '') {
            msgDiag = 'Le diagnostic est obligatoire.';
        } else if (diag.length < 3) {
            msgDiag = 'Le diagnostic doit contenir 3 caractères minimum.';
        }
        if (!afficherErreur(diagnostic, msgDiag)) ok = false;

        // 2) contenu : obligatoire, 5 caracteres minimum
        const texte = contenu.value.trim();
        let msgContenu = '';
        if (texte === '') {
            msgContenu = "Le contenu de l'ordonnance est obligatoire.";
        } else if (texte.length < 5) {
            msgContenu = 'Le contenu doit contenir 5 caractères minimum.';
        }
        if (!afficherErreur(contenu, msgContenu)) ok = false;

        // 3) bilan : facultatif, mais si rempli -> 3 caracteres minimum
        const b = bilan.value.trim();
        const msgBilan = (b !== '' && b.length < 3) ? 'Le bilan doit contenir 3 caractères minimum (ou rester vide).' : '';
        if (!afficherErreur(bilan, msgBilan)) ok = false;

        return ok;
    }

    // ---------- A l'envoi : si une erreur, on bloque l'envoi ----------
    let dejaEssaye = false;
    form.addEventListener('submit', function (e) {
        dejaEssaye = true;
        if (!verifier()) {
            e.preventDefault();
        }
    });

    // ---------- Apres un 1er essai, on re-verifie en direct pendant la saisie ----------
    form.addEventListener('input', function () { if (dejaEssaye) verifier(); });
});
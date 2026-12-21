// ============ CONTROLE DE SAISIE JS : formulaire de rendez-vous ============
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formRdv');
    if (!form) return;   // cette page n'a pas le formulaire -> on ne fait rien

    // les champs du formulaire
    const medecin = document.getElementById('id_medecin');
    const date = document.getElementById('date_rendez_vous');
    const type = document.getElementById('type_rendez_vous');
    const symptomes = document.getElementById('description_symptomes');
    const duree = document.getElementById('duree_symptomes');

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

        // 1) medecin choisi
        if (!afficherErreur(medecin, medecin.value === '' ? 'Veuillez choisir un médecin.' : '')) ok = false;

        // 2) date remplie et dans le futur
        let msgDate = '';
        const dateChoisie = new Date(date.value);

        if (date.value === '') {
        msgDate = 'La date du rendez-vous est obligatoire.';
        } else if (isNaN(dateChoisie.getTime())) {
        msgDate = 'Veuillez saisir une date valide.';
    } else if (dateChoisie <= new Date()) {
    msgDate = 'La date du rendez-vous doit être dans le futur.';
    }
        if (!afficherErreur(date, msgDate)) ok = false;

        // 3) "En ligne" seulement si le medecin accepte la teleconsultation
        let msgType = '';
        const option = medecin.options[medecin.selectedIndex];
        if (type.value === 'en_ligne' && option && option.value !== '' && option.dataset.enLigne !== '1') {
            msgType = "Ce médecin n'accepte pas les consultations en ligne.";
        }
        if (!afficherErreur(type, msgType)) ok = false;

        // 4) symptomes : 10 caracteres minimum
        const texte = symptomes.value.trim();
        let msgSympt = '';
        if (texte === '') {
            msgSympt = 'La description des symptômes est obligatoire.';
        } else if (texte.length < 10) {
            msgSympt = 'Décrivez vos symptômes (10 caractères minimum).';
        }
        if (!afficherErreur(symptomes, msgSympt)) ok = false;

        // 5) duree : 50 caracteres maximum
        if (!afficherErreur(duree, duree.value.trim().length > 50 ? 'La durée ne doit pas dépasser 50 caractères.' : '')) ok = false;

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
    form.addEventListener('change', function () { if (dejaEssaye) verifier(); });
});
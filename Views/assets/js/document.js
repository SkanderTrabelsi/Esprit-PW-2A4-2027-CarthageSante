// ============ CONTROLE DE SAISIE JS : formulaire de document ============
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formDoc');
    if (!form) return;   // cette page n'a pas le formulaire -> on ne fait rien

    // les champs du formulaire
    const type = document.getElementById('type_document');
    const fichier = document.getElementById('fichier');
    const obligatoire = form.dataset.obligatoire === '1';   // fichier requis ? (ajout = oui, modif = non)
    const TAILLE_MAX = 5 * 1024 * 1024;                     // 5 Mo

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

        // 1) type choisi
        if (!afficherErreur(type, type.value === '' ? 'Choisissez un type de document.' : '')) ok = false;

        // 2) fichier : present (si obligatoire), bonne extension, taille max
        let msgFichier = '';
        if (fichier.files.length === 0) {
            if (obligatoire) msgFichier = 'Veuillez choisir un fichier.';
        } else {
            const f = fichier.files[0];
            if (!/\.(jpe?g|png|pdf)$/i.test(f.name)) {
                msgFichier = 'Seuls les fichiers JPG, PNG et PDF sont acceptés.';
            } else if (f.size > TAILLE_MAX) {
                msgFichier = 'Fichier trop lourd (5 Mo maximum).';
            }
        }
        if (!afficherErreur(fichier, msgFichier)) ok = false;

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
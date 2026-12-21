// ============ API JITSI : bouton "Generer le lien" ============
document.addEventListener('DOMContentLoaded', function () {

    const bouton = document.getElementById('btnGenererLien');
    const champ = document.getElementById('lien_reunion');
    const plateforme = document.getElementById('plateforme');
    if (!bouton || !champ) return;   // pas sur cette page -> on ne fait rien

    bouton.addEventListener('click', function () {
        // 1) un code aleatoire de 10 caracteres (lettres minuscules + chiffres)
        const lettres = 'abcdefghijklmnopqrstuvwxyz0123456789';
        const hasard = new Uint32Array(10);
        crypto.getRandomValues(hasard);
        let code = '';
        for (let i = 0; i < hasard.length; i++) {
            code += lettres[hasard[i] % lettres.length];
        }

        // 2) le lien Jitsi : une salle unique par rendez-vous
        champ.value = 'https://meet.jit.si/CarthageSante-' + bouton.dataset.rdv + '-' + code;

        // 3) on choisit la plateforme Jitsi et on efface une eventuelle erreur
        if (plateforme) plateforme.value = 'Jitsi Meet';
        champ.classList.remove('is-invalid');
    });
    
    // ---------- Heure de fin : par defaut = heure de debut + 45 minutes ----------
    const debut = document.getElementById('heure_debut');
    const fin = document.getElementById('heure_fin');
    if (debut && fin) {
        // en creation, la fin est "automatique" ; si le medecin la modifie lui-meme, on n'y touche plus
        let finModifiee = fin.dataset.auto !== '1';
        fin.addEventListener('input', function () { finModifiee = true; });

        debut.addEventListener('input', function () {
            if (finModifiee || debut.value === '') return;
            const morceaux = debut.value.split(':').map(Number);
            const total = morceaux[0] * 60 + morceaux[1] + 45;
            if (total >= 24 * 60) {
                fin.value = '23:59';                       // on ne depasse pas minuit
            } else {
                fin.value = String(Math.floor(total / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
            }
        });
    }
});
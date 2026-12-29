// Verification en direct de l'ordonnance (allergies, interactions) pendant que le medecin ecrit
const champContenu = document.getElementById("contenu");
const zoneAlertes = document.getElementById("alertes_secu");
const formOrd = document.getElementById("formOrdonnance");

if (champContenu && zoneAlertes && formOrd) {
    let minuterie = null;

    //envoie le texte au serveur et affiche l'encadre d'alertes qu'il renvoie
    function verifier() {
        const donnees = new FormData();
        donnees.append("id_rdv", formOrd.dataset.rdv);
        donnees.append("contenu", champContenu.value);
        fetch("verifier_ordonnance.php", { method: "POST", body: donnees })
            .then(function (reponse) { return reponse.ok ? reponse.text() : ""; })
            .then(function (html) {
                //on garde la case "forcer" cochee si elle l'etait deja
                const etaitCochee = document.getElementById("forcer") && document.getElementById("forcer").checked;
                zoneAlertes.innerHTML = html;
                if (etaitCochee && document.getElementById("forcer")) {
                    document.getElementById("forcer").checked = true;
                }
            })
            .catch(function () { /* en cas d'erreur reseau on n'affiche rien */ });
    }

    //on attend 0,6 s apres la derniere frappe (marche aussi avec la dictee vocale : elle declenche "input")
    champContenu.addEventListener("input", function () {
        clearTimeout(minuterie);
        minuterie = setTimeout(verifier, 600);
    });
    verifier();   // une premiere fois au chargement (modification d'une ordonnance existante)
}
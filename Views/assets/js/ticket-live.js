const zoneChat = document.getElementById("chatCorps");

//pas de chat sur la page (lien invalide)
if (zoneChat) {
    //on relit la page et on remplace le chat seulement s'il y a du nouveau
    async function rafraichir() {
        //onglet cache : on ne fait rien
        if (document.hidden) {
            return;
        }
        try {
            const reponse = await fetch(window.location.href);
            const texte = await reponse.text();
            const doc = new DOMParser().parseFromString(texte, "text/html");
            const nouvelleZone = doc.getElementById("chatCorps");

            if (nouvelleZone && nouvelleZone.innerHTML !== zoneChat.innerHTML) {
                //si l'utilisateur est deja en bas, on descend avec les nouveaux messages
                const enBas = zoneChat.scrollHeight - zoneChat.scrollTop - zoneChat.clientHeight < 80;
                zoneChat.innerHTML = nouvelleZone.innerHTML;
                if (enBas) {
                    zoneChat.scrollTop = zoneChat.scrollHeight;
                }
            }
        } catch (erreur) {
            //probleme de reseau : on reessaye au prochain tour
        }
    }

    setInterval(rafraichir, 5000);
}
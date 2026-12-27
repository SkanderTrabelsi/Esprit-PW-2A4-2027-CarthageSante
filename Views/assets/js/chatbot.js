//assistant carthage sante : tout est dans une fonction pour ne pas entrer en conflit avec les autres scripts
(function () {
    const boutonOuvrir = document.getElementById("chatbot-ouvrir");
    const fenetre = document.getElementById("chatbot-fenetre");
    const boutonFermer = document.getElementById("chatbot-fermer");
    const zoneMessages = document.getElementById("chatbot-messages");
    const suggestions = document.getElementById("chatbot-suggestions");
    const formulaire = document.getElementById("chatbot-form");
    const champ = document.getElementById("chatbot-champ");

    //pas de bulle sur cette page
    if (!boutonOuvrir || !fenetre) {
        return;
    }

    const CLE_HISTORIQUE = "chatbot-historique";
    let enCours = false;       //vrai tant qu'on attend une reponse (evite le double envoi)
    let historique = [];       //les messages de la conversation (gardes dans le navigateur)

    //enregistrer la conversation pour qu'elle survive au changement de page
    function sauvegarder() {
        try {
            sessionStorage.setItem(CLE_HISTORIQUE, JSON.stringify(historique));
        } catch (erreur) {
            //stockage indisponible : on continue sans memoire
        }
    }

    //afficher un message (de = "bot" ou "moi") ; memoriser = faux quand on reaffiche l'historique
    function ajouterMessage(de, texte, liens, memoriser) {
        const bulle = document.createElement("div");
        bulle.className = "chatbot-msg " + de;

        //le texte : createTextNode (pas de html) et un <br> pour chaque retour a la ligne
        texte.split("\n").forEach(function (ligne, i) {
            if (i > 0) {
                bulle.appendChild(document.createElement("br"));
            }
            bulle.appendChild(document.createTextNode(ligne));
        });

        //les boutons de lien
        if (liens && liens.length > 0) {
            const zoneLiens = document.createElement("div");
            zoneLiens.className = "chatbot-liens";
            liens.forEach(function (lien) {
                const a = document.createElement("a");
                a.className = "chatbot-lien";
                a.href = lien.url;
                a.textContent = lien.texte;
                zoneLiens.appendChild(a);
            });
            bulle.appendChild(zoneLiens);
        }

        zoneMessages.appendChild(bulle);
        zoneMessages.scrollTop = zoneMessages.scrollHeight;

        if (memoriser !== false) {
            historique.push({ de: de, texte: texte, liens: liens || [] });
            sauvegarder();
        }
        return bulle;
    }

    //reafficher la conversation precedente (si on vient d'une autre page)
    try {
        historique = JSON.parse(sessionStorage.getItem(CLE_HISTORIQUE)) || [];
    } catch (erreur) {
        historique = [];
    }
    historique.forEach(function (m) {
        ajouterMessage(m.de, m.texte, m.liens, false);
    });
    if (historique.length > 0) {
        suggestions.hidden = true;
    }

    //ouvrir / fermer la fenetre
    function ouvrir() {
        fenetre.hidden = false;
        boutonOuvrir.setAttribute("aria-expanded", "true");
        //premier affichage : message d'accueil
        if (historique.length === 0) {
            ajouterMessage("bot", "Bonjour ! Je suis l'assistant de Carthage Santé. Que puis-je faire pour vous ?", []);
        }
        champ.focus();
    }

    function fermer() {
        fenetre.hidden = true;
        boutonOuvrir.setAttribute("aria-expanded", "false");
    }

    boutonOuvrir.addEventListener("click", function () {
        if (fenetre.hidden) {
            ouvrir();
        } else {
            fermer();
        }
    });
    boutonFermer.addEventListener("click", fermer);
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && !fenetre.hidden) {
            fermer();
        }
    });

    //envoyer une question au serveur (chatbot.php) et afficher la reponse
    async function envoyer(question) {
        if (enCours) {
            return;
        }
        enCours = true;
        ajouterMessage("moi", question, []);
        champ.value = "";
        suggestions.hidden = true;

        //"l'assistant ecrit..." (trois points)
        const attente = document.createElement("div");
        attente.className = "chatbot-msg bot chatbot-ecrit";
        attente.innerHTML = "<span></span><span></span><span></span>";
        zoneMessages.appendChild(attente);
        zoneMessages.scrollTop = zoneMessages.scrollHeight;

        try {
            const reponse = await fetch("chatbot.php", {
                method: "POST",
                body: new URLSearchParams({ question: question })
            });
            const data = await reponse.json();
            attente.remove();
            ajouterMessage("bot", data.texte, data.liens);
        } catch (erreur) {
            attente.remove();
            ajouterMessage("bot", "Désolé, l'assistant est indisponible pour le moment. Réessayez dans un instant.", []);
        } finally {
            enCours = false;
            champ.focus();
        }
    }

    formulaire.addEventListener("submit", function (event) {
        event.preventDefault();
        const question = champ.value.trim();
        if (question !== "") {
            envoyer(question);
        }
    });

    suggestions.querySelectorAll("button").forEach(function (bouton) {
        bouton.addEventListener("click", function () {
            envoyer(bouton.textContent);
        });
    });
})();
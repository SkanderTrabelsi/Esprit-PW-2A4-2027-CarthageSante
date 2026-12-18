const zoneDonnees = document.getElementById("donnees-stats");
const ongletStats = document.querySelector('a[href="#statistiques"]');

//seulement si la page a l'onglet, les donnees, et que chart.js est charge
if (zoneDonnees && ongletStats && typeof Chart !== "undefined") {
    //les donnees envoyees par php (attributs data-)
    const parStatut = JSON.parse(zoneDonnees.dataset.statuts);
    const parJour = JSON.parse(zoneDonnees.dataset.jours);
    const top = JSON.parse(zoneDonnees.dataset.top);

    //memes couleurs que les badges de statut : attente, confirmee, refusee, retiree, annulee
    const couleursStatut = ["#ffc107", "#0d6efd", "#dc3545", "#198754", "#6c757d"];

    let graphiques = [];

    //lire une variable css du site (couleur du texte, couleur principale...)
    function couleur(nomVariable, secours) {
        const valeur = getComputedStyle(document.documentElement).getPropertyValue(nomVariable).trim();
        return valeur || secours;
    }

    function creerGraphiques() {
        //on detruit les anciens graphiques (retour sur l'onglet, changement de theme)
        graphiques.forEach(function (g) {
            g.destroy();
        });
        graphiques = [];

        const canvasStatuts = document.getElementById("graphStatuts");
        const canvasJours = document.getElementById("graphJours");
        const canvasTop = document.getElementById("graphTop");
        //pas de reservation : le php n'a pas affiche les canvas
        if (!canvasStatuts) {
            return;
        }

        //couleurs selon le theme clair ou sombre
        Chart.defaults.color = couleur("--default-color", "#444444");
        Chart.defaults.borderColor = "rgba(128, 128, 128, 0.25)";
        const principale = couleur("--accent-color", "#104840");
        const fond = couleur("--surface-color", "#ffffff");

        //1) reservations par statut
        graphiques.push(new Chart(canvasStatuts, {
            type: "doughnut",
            data: {
                labels: parStatut.labels,
                datasets: [{
                    data: parStatut.valeurs,
                    backgroundColor: couleursStatut,
                    borderColor: fond,
                    borderWidth: 2
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { position: "bottom" } }
            }
        }));

        //2) reservations des 14 derniers jours
        graphiques.push(new Chart(canvasJours, {
            type: "bar",
            data: {
                labels: parJour.labels,
                datasets: [{
                    label: "Réservations",
                    data: parJour.valeurs,
                    backgroundColor: principale,
                    borderRadius: 4
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        }));

        //3) top 5 des medicaments
        graphiques.push(new Chart(canvasTop, {
            type: "bar",
            data: {
                labels: top.labels,
                datasets: [{
                    label: "Quantité réservée",
                    data: top.valeurs,
                    backgroundColor: principale,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: "y",
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                    y: { grid: { display: false } }
                }
            }
        }));
    }

    //on dessine quand l'onglet devient visible (un canvas cache a une taille 0)
    ongletStats.addEventListener("shown.bs.tab", creerGraphiques);

    //bouton lune / soleil : si l'onglet est affiche on redessine avec les nouvelles couleurs
    new MutationObserver(function () {
        if (ongletStats.classList.contains("active")) {
            creerGraphiques();
        }
    }).observe(document.documentElement, { attributes: true, attributeFilter: ["data-bs-theme"] });
}
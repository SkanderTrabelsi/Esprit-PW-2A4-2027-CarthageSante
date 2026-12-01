const formulaire = document.getElementById("formAjout");
//champs
const nom = document.getElementById("nom_medicament");
const cat = document.getElementById("categorie");
const des = document.getElementById("description");
const des_c = document.getElementById("description_categorie");
const prix = document.getElementById("prix");
const qut = document.getElementById("quantite");
const recherche = document.getElementById("med_cat-search");
//les carte avec medic
const cartesStock = document.querySelectorAll(".stock-card-col");
const msgAucunResultat = document.getElementById("aucun-resultat-recherche");
//les champs des liste
const list_m = document.querySelectorAll("#liste-medicaments option");
const list_c = document.querySelectorAll("#liste-categories option");
//modals
const modal = document.getElementById("modalAjout");
const modalModif = document.getElementById("modalModif");
const modalSuppr = document.getElementById("modalSuppr");   

//nabathou les donne lel modal spr
modalSuppr.addEventListener("show.bs.modal", function () {
    //les champs du modal
    const id_stock = document.getElementById("suppr_id_stock");
    const suppr_nom = document.getElementById("suppr_nom");
    //ne5dhou les donne mel model modif (deja mahloul)
    const modifIdStock = document.getElementById("modif_id_stock");
    const modifNom = document.getElementById("modif_nom");

    id_stock.value = modifIdStock.value;    // nabathou el id mta stock lel model
    suppr_nom.textContent = modifNom.value;
});

//nabathou les donne lel modal modif
modalModif.addEventListener("show.bs.modal", function (event) {
    //les champs du modal
    const id_pharmacie = document.getElementById("modif_id_pharmacie");
    const id_stock = document.getElementById("modif_id_stock");
    const modif_nom = document.getElementById("modif_nom");
    const modif_categorie = document.getElementById("modif_categorie");
    const modif_description = document.getElementById("modif_description");
    const modif_description_categorie = document.getElementById("modif_description_categorie");
    const modif_prix = document.getElementById("modif_prix");
    const modif_quantite = document.getElementById("modif_quantite");
    const image_ancienne = document.getElementById("modif_apercu");


    const div = event.relatedTarget;   // div eli halet le modal 
    id_pharmacie.value = div.dataset.id_pharmacie;    // nabathou el id mta pharmacie lel model
    id_stock.value = div.dataset.id_stock;    // nabathou el id mta stock lel model
    modif_nom.value = div.dataset.nom;
    modif_categorie.value = div.dataset.categorie;
    modif_description.value = div.dataset.description;
    modif_description_categorie.value = div.dataset.description_categorie;
    modif_prix.value = div.dataset.prix;
    modif_quantite.value = div.dataset.quantite;
    image_ancienne.src = "../" +div.dataset.image;
});

//fnc afficher les erreur 
function affe(input, message) {
    const groupe = input.closest(".input-group") || input.closest(".form-check");
    const spanErreur = groupe.previousElementSibling ;
    spanErreur.classList.add("erreur-msg", "text-danger", "small", "mt-1", "mb-2");
    
    if (message) {
        input.classList.add("is-invalid");
        spanErreur.textContent = message;
    } else {
        input.classList.remove("is-invalid");
        spanErreur.textContent = "";
    }
}

//filtrage par recherche
function filtrer() {
    const texte = recherche.value.trim().toLowerCase().replaceAll(" ", "");
    let nbVisibles = 0;

    cartesStock.forEach(function (col) {
        const carte = col.querySelector(".medicament-card");
        const nomMed = (carte?.dataset.nom || "").toLowerCase().replaceAll(" ", "");
        const catMed = (carte?.dataset.categorie || "").toLowerCase().replaceAll(" ", "");
        const okTexte = texte === "" || nomMed.includes(texte) || catMed.includes(texte);
        //nahiw les carte eli mahomch fel recherche
        col.classList.toggle("d-none", !okTexte );
        if (okTexte) {
            nbVisibles++;
        }
    });
    msgAucunResultat.classList.toggle("d-none", nbVisibles > 0 || cartesStock.length === 0);
}

//controle saisie
formulaire.addEventListener("submit", function (event) {
    event.preventDefault();
    let frmv = true;

    if(nom.value.trim() === ""){
        affe(nom,"Le nom est obligatoire");
        frmv = false;
    }else {
        affe(nom, "");
    }

    if(cat.value.trim() === ""){
        affe(cat,"La categorie est obligatoire");
        frmv = false;
    }else {
        affe(cat, "");
    }

    if(!des.readOnly && des.value.trim() === ""){
        affe(des,"Ce medicament est nouveau : sa description est obligatoire");
        frmv = false;
    }else {
        affe(des, "");
    }

    if(!des_c.readOnly && des_c.value.trim() === ""){
        affe(des_c,"Cette categorie est nouvelle : sa description est obligatoire");
        frmv = false;
    }else {
        affe(des_c, "");
    }

    const p = prix.value.trim().replace(",", ".");
    if(p === "" || isNaN(p) ||  Number(p) <= 0){
        affe(prix,"Le prix doit etre superieur a 0");
        frmv = false;
    }else {
        affe(prix, "");
    }

    const q = qut.value.trim();
    if(q === "" || !/^\d+$/.test(q)){
        affe(qut,"La quantite doit etre un nombre positif ou nul");
        frmv = false;
    }else {
        affe(qut, "");
    }

    //nabathou le formulair si tt est corecte
    if (frmv) {
        formulaire.submit();
    }
});

//chercher le medicament eli tektab fel liste
function chercherMedicament() {
    const nom_med = nom.value.trim().toLowerCase();
    let trouv = null;

    list_m.forEach(function (option) {
        if (option.value.toLowerCase() === nom_med) {
            trouv = option;
        }
    });

    //el dwe mawjoud fel dataliste(fel BD) donc nemchiw n3amrou les info
    if(trouv !== null){
        des.value = trouv.dataset.description;
        cat.value = trouv.dataset.categorie;
        des.readOnly = true;
        cat.readOnly = true;
        des.classList.add("bg-body-secondary");
        cat.classList.add("bg-body-secondary");
        chercherCategorie();
    }else{
        if(des.readOnly === true){
            des.value = "";
            cat.value = "";
            des.readOnly = false;
            cat.readOnly = false;
            des.classList.remove("bg-body-secondary");
            cat.classList.remove("bg-body-secondary");
            chercherCategorie();
        }
    }
}

//chercher la categorie eli tketbet fel liste
function chercherCategorie() {
    const nom_cat = cat.value.trim().toLowerCase();
    let trouv = null;

    list_c.forEach(function (option) {
        if (option.value.toLowerCase() === nom_cat) {
            trouv = option;
        }
    });

    //el cat mawjouda fel dataliste(fel BD) donc nemchiw n3amrou les info
    if(trouv !== null){
        des_c.value = trouv.dataset.description;
        des_c.readOnly = true;
        des_c.classList.add("bg-body-secondary");
    }else{
        if(des_c.readOnly === true){
            des_c.value = ""; 
            des_c.readOnly = false;
            des_c.classList.remove("bg-body-secondary");
        }
    }
}

recherche.addEventListener("input", filtrer);
filtrer();
nom.addEventListener("input", chercherMedicament);
cat.addEventListener("input", chercherCategorie);
//idha ken el modal yet7al avec des valeurs (apres une erreur php)
chercherMedicament();
chercherCategorie();

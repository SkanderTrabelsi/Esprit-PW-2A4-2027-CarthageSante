const formulaire = document.getElementById("formAjout");
//modals
const modal = document.getElementById("modalAjout");
const modalModif = document.getElementById("modalModif");
const modalSuppr = document.getElementById("modalSuppr"); 
//champs
const nom = document.getElementById("nom");
const cat = document.getElementById("categorie") || null;  //pour la page med tekhouh w page cat tekho null
const des = document.getElementById("description");
const poso = document.getElementById("posologie") || null;  //pour la page med tekhouh w page cat tekho null
const recherche = document.getElementById("med_cat-search");
//ligne daffichage dun medicament
const lignes = document.querySelectorAll("tbody tr"); 

//filtrage par recherche et filtre
function filtrer() {
    const texte = recherche.value.trim().toLowerCase().replaceAll(" ", "");

    lignes.forEach(function (ligne) {
        const okTexte = ligne.textContent.toLowerCase().includes(texte);

        //nahiw les tr eli mahomch fel recherche wala filtre
        ligne.classList.toggle("d-none", !okTexte );
    });
}

//nabathou les donne lel modal spr
modalSuppr.addEventListener("show.bs.modal", function (event) {
    const bouton = event.relatedTarget;   // btn eli hal le modal
    //les champs du modal
    const id_stock = document.getElementById("suppr_id_stock");
    const suppr_nom = document.getElementById("suppr_nom");

    // nabathou les donnee lel champs ta modal
    id_stock.value = bouton.dataset.id;    
    suppr_nom.textContent = bouton.dataset.nom;
});

//nabathou les donne lel modal modif
modalModif.addEventListener("show.bs.modal", function (event) {
    const bouton = event.relatedTarget;   // btn eli hal le modal
    //les champs du modal
    const id_med = document.getElementById("modif_id_med");
    const modif_nom = document.getElementById("modif_nom");
    const modif_description = document.getElementById("modif_description");
    
    // nabathou les donnee lel champs ta modal
    id_med.value = bouton.dataset.id;    
    modif_nom.value = bouton.dataset.nom;
    modif_description.value = bouton.dataset.des;

    //idha ken fel page med
    if(cat !== null && poso !== null){
        const modif_categorie = document.getElementById("modif_categorie");
        const modif_posologie = document.getElementById("modif_posologie");
        modif_categorie.value = bouton.dataset.cat;
        modif_posologie.value = bouton.dataset.poso;
    }

});

//chercher le medicament eli tektab fel liste
function chercherNom() {
    const nom_r = nom.value.trim().toLowerCase();
    let trouv = false;

    lignes.forEach(function (option) {
        if (option.dataset.nom.trim().toLowerCase() === nom_r) {
            trouv = true;
        }
    });
    return trouv;
    
}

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

//controle saisie
formulaire.addEventListener("submit", function (event) {
    event.preventDefault();
    let frmv = true;

    if(nom.value.trim() === ""){
        affe(nom,"Le nom est obligatoire");
        frmv = false;
    }else if(chercherNom()=== true){
        affe(nom,"Ce nom existe deja!");
        frmv = false;
    } else {
        affe(nom, "");
    }

    if(des.value.trim() === ""){
        affe(des,"La description est obligatoire");
        frmv = false;
    }else {
        affe(des, "");
    }
    
    if(cat !== null){
        if(cat.value.trim() === ""){
            affe(cat,"La categorie est obligatoire");
            frmv = false;
        }else {
            affe(cat, "");
        }   
    }

    if(poso !== null){
        if(poso.value.trim() === ""){
            affe(poso,"La posologie est obligatoire");
            frmv = false;
        }else {
            affe(poso, "");
        } 
    }

    //nabathou le formulair si tt est corecte
    if (frmv) {
        formulaire.submit();
    }
});



recherche.addEventListener("input", filtrer);
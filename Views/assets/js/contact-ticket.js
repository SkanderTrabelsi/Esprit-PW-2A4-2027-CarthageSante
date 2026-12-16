const formulaire = document.getElementById("formu");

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
    //les champs 
    const nom = document.getElementById("contactNom");
    const email = document.getElementById("contactEmail");
    const tel = document.getElementById("contactTelephone");
    const sujet = document.getElementById("contactSujet");
    const msg = document.getElementById("contactMessage");

    if(nom){
        if(nom.value.trim() === "" || nom.value.length > 60){
            affe(nom,"Le nom est obligatoir est ne dois pas deppaser 60 caractare");
            frmv = false;
        }else{
            affe(nom,"");
        }
    }
    if(email){
        if(email.value.trim() === ""){
            affe(email,"L'email est obligatoire");
            frmv = false;
        }else if (! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
            affe(email, "L'adresse e-mail n'est pas valide.");
            frmv = false;
        } else {
            affe(email, "");
        }
    }
    if(tel){
        if(tel.value.trim() !== ""){
            if( !( /^\d+$/.test(tel.value) ) ||  ! (tel.value.startsWith("2") || tel.value.startsWith("4") || tel.value.startsWith("5") || tel.value.startsWith("9") )  ){
                affe(tel,"Le numero n'est pas valide");
                frmv = false;
            }else if(tel.value.length != 8){
                affe(tel,"Le numero est composer de 8 chiffres");
                frmv = false;
            }else{
                affe(tel, "");
            }  
        }else{
            affe(tel, "");
        } 
    }
    if(sujet.value.trim() === "" || sujet.value.length < 10 || sujet.value.length > 100){
        affe(sujet,"le sujet est obligatoir est doit etre au minimum a 10 caractaire et au maximum a 100 caractaire");
        frmv = false;
    }else{
        affe(sujet,"");
    }
    if(msg.value.trim() === "" || msg.value.length < 20 || msg.value.length > 1000){
        affe(msg,"le message est obligatoir est doit etre au minimum a 20 caractaire et au maximum a 1000 caractaire");
        frmv = false;
    }else{
        affe(msg,"");
    }

    if(frmv){
        formulaire.submit();
    }


});
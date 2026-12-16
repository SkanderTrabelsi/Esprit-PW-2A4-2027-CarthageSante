const formulaire = document.getElementById("formu");
const corps = document.getElementById("chatCorps");
const msg = document.getElementById("suiviMessage");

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
    const msg = document.getElementById("suiviMessage");

    if(msg.value.trim() === "" || msg.value.length < 5 || msg.value.length > 1000){
        affe(msg,"le message est obligatoir est doit etre au minimum a 5 caractaire et au maximum a 1000 caractaire");
        frmv = false;
    }else{
        affe(msg,"");
    }

    if(frmv){
        formulaire.submit();
    }


});

//narjou lel ekher msg 
if (corps){
    corps.scrollTop = corps.scrollHeight;
}

//le champ grandit quand on ecrit
function ajusterHauteur() {
    msg.style.height = "auto";
    msg.style.height = Math.min(msg.scrollHeight, 140) + "px";
}
ajusterHauteur();
msg.addEventListener("input", ajusterHauteur);

//el entre tabath el msg w entre maj saut de ligne
msg.addEventListener("keydown", function (e) {
    if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
        formulaire.requestSubmit();
    }
});
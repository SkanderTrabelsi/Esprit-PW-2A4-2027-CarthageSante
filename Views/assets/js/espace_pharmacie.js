//les donnees envoyees par PHP (attributs data- du formulaire d'ajout)
const formAjout = document.getElementById("formAjout");
const medicaments = JSON.parse(formAjout.dataset.medicaments);
const categories = JSON.parse(formAjout.dataset.categories);

//les champs du formulaire d'ajout
const fNom = document.getElementById("nom_medicament");
const fCat = document.getElementById("categorie");
const fDesc = document.getElementById("description");
const fDescCat = document.getElementById("description_categorie");
const fPrix = document.getElementById("prix");
const fQte = document.getElementById("quantite");
const fImg = document.getElementById("image");
const sugMed = document.getElementById("suggestions-medicament");
const sugCat = document.getElementById("suggestions-categorie");
const modalAjout = document.getElementById("modalAjout");

//les champs de la fiche de modification
const formModif = document.getElementById("formModif");
const modalModif = document.getElementById("modalModif");
const mNom = document.getElementById("modif_nom");
const mCat = document.getElementById("modif_categorie");
const mDesc = document.getElementById("modif_description");
const mDescCat = document.getElementById("modif_description_categorie");
const mPrix = document.getElementById("modif_prix");
const mQte = document.getElementById("modif_quantite");
const mImg = document.getElementById("modif_image");
const mApercu = document.getElementById("modif_apercu");
const mNote = document.getElementById("modif_note");
const sugModifCat = document.getElementById("suggestions-modif-categorie");
const modalSuppr = document.getElementById("modalSuppr");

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

//texte propre pour comparer : minuscule, sans accent, sans espace en trop
function normaliser(texte) {
    return texte.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().replace(/\s+/g, " ").trim();
}

//champ en lecture seule avec une valeur
function verrouiller(champ, valeur) {
    champ.value = valeur;
    champ.readOnly = true;
    champ.classList.add("bg-body-secondary");
}

//champ libre
function deverrouiller(champ) {
    champ.readOnly = false;
    champ.classList.remove("bg-body-secondary");
}

//chercher par nom exact (sans tenir compte des majuscules et accents)
function trouverMedicament(nom) {
    return medicaments.find(function (m) {
        return normaliser(m.nom) === normaliser(nom);
    });
}
function trouverCategorie(nom) {
    return categories.find(function (c) {
        return normaliser(c.nom) === normaliser(nom);
    });
}

//categorie : si elle existe on affiche sa description (lecture seule), sinon le champ est libre
function synchroniserCategorie(champCat, champDescCat) {
    const cat = trouverCategorie(champCat.value);
    if (cat) {
        verrouiller(champDescCat, cat.description ?? "");
    } else if (champDescCat.readOnly) {
        deverrouiller(champDescCat);
        champDescCat.value = "";
    }
}

//medicament : si il existe on reprend sa description et sa categorie (lecture seule)
function synchroniserMedicament() {
    const med = trouverMedicament(fNom.value);
    if (med) {
        verrouiller(fDesc, med.description ?? "");
        verrouiller(fCat, med.categorie);
        synchroniserCategorie(fCat, fDescCat);
    } else if (fDesc.readOnly) {
        //il existait avant : on vide et on libere les champs
        deverrouiller(fDesc);
        fDesc.value = "";
        deverrouiller(fCat);
        fCat.value = "";
        deverrouiller(fDescCat);
        fDescCat.value = "";
    }
}

//afficher les suggestions : ceux qui COMMENCENT par ce que l'utilisateur tape
function afficherSuggestions(champ, boite, noms, apresChoix) {
    boite.innerHTML = "";
    const texte = normaliser(champ.value);
    if (texte === "" || champ.readOnly) {
        boite.classList.add("d-none");
        return;
    }
    const trouves = noms.filter(function (nom) {
        return normaliser(nom).startsWith(texte);
    }).slice(0, 8);
    if (trouves.length === 0) {
        boite.classList.add("d-none");
        return;
    }
    trouves.forEach(function (nom) {
        const bouton = document.createElement("button");
        bouton.type = "button";
        bouton.className = "list-group-item list-group-item-action";
        bouton.textContent = nom;
        bouton.addEventListener("click", function () {
            champ.value = nom;
            boite.classList.add("d-none");
            apresChoix();
        });
        boite.appendChild(bouton);
    });
    boite.classList.remove("d-none");
}

//brancher les suggestions sur un champ
function activerSuggestions(champ, boite, noms, apresChoix) {
    champ.addEventListener("input", function () {
        apresChoix();
        afficherSuggestions(champ, boite, noms, apresChoix);
    });
    champ.addEventListener("blur", function () {
        setTimeout(function () {
            boite.classList.add("d-none");
        }, 150);
    });
}

//controle prix, quantite et image (meme controle pour l'ajout et la modification)
function verifierPrixQuantiteImage(prix, qte, img) {
    let ok = true;

    const p = prix.value.trim().replace(",", ".");
    if (p === "" || isNaN(p) || Number(p) <= 0) {
        affe(prix, "Le prix doit etre superieur a 0");
        ok = false;
    } else {
        affe(prix, "");
    }

    if (!/^\d+$/.test(qte.value.trim())) {
        affe(qte, "La quantite doit etre un nombre entier positif ou nul");
        ok = false;
    } else {
        affe(qte, "");
    }

    if (img.files.length > 0) {
        const f = img.files[0];
        if (!["image/jpeg", "image/png", "image/webp"].includes(f.type)) {
            affe(img, "L'image doit etre au format JPG, PNG ou WEBP");
            ok = false;
        } else if (f.size > 2 * 1024 * 1024) {
            affe(img, "L'image ne doit pas depasser 2 Mo");
            ok = false;
        } else {
            affe(img, "");
        }
    } else {
        affe(img, "");
    }
    return ok;
}

//controle nom, categorie et descriptions (seulement les champs qu'on peut ecrire)
function verifierMedicament(nom, cat, desc, descCat) {
    let ok = true;

    if (nom.readOnly) {
        affe(nom, "");
    } else if (nom.value.trim() === "") {
        affe(nom, "Le nom du medicament est obligatoire");
        ok = false;
    } else if (nom.value.trim().length > 150) {
        affe(nom, "Le nom ne depasse pas 150 caracteres");
        ok = false;
    } else {
        affe(nom, "");
    }

    if (cat.readOnly) {
        affe(cat, "");
    } else if (cat.value.trim() === "") {
        affe(cat, "La categorie est obligatoire");
        ok = false;
    } else if (cat.value.trim().length > 100) {
        affe(cat, "La categorie ne depasse pas 100 caracteres");
        ok = false;
    } else {
        affe(cat, "");
    }

    if (desc.readOnly) {
        affe(desc, "");
    } else if (desc.value.trim() === "") {
        affe(desc, "La description du medicament est obligatoire");
        ok = false;
    } else if (desc.value.trim().length > 1000) {
        affe(desc, "La description ne depasse pas 1000 caracteres");
        ok = false;
    } else {
        affe(desc, "");
    }

    if (descCat.readOnly) {
        affe(descCat, "");
    } else if (descCat.value.trim() === "") {
        affe(descCat, "Cette categorie est nouvelle : sa description est obligatoire");
        ok = false;
    } else if (descCat.value.trim().length > 1000) {
        affe(descCat, "La description ne depasse pas 1000 caracteres");
        ok = false;
    } else {
        affe(descCat, "");
    }
    return ok;
}

// ============ FORMULAIRE D'AJOUT ============

activerSuggestions(fNom, sugMed, medicaments.map(function (m) { return m.nom; }), synchroniserMedicament);
activerSuggestions(fCat, sugCat, categories.map(function (c) { return c.nom; }), function () {
    synchroniserCategorie(fCat, fDescCat);
});

//controle saisie
formAjout.addEventListener("submit", function (event) {
    event.preventDefault();
    let frmv = true;

    if (!verifierMedicament(fNom, fCat, fDesc, fDescCat)) {
        frmv = false;
    }
    if (!verifierPrixQuantiteImage(fPrix, fQte, fImg)) {
        frmv = false;
    }

    //nabathou le formulair si tt est corecte
    if (frmv) {
        formAjout.submit();
    }
});

//quand on ferme le modal : on vide tout
modalAjout.addEventListener("hidden.bs.modal", function () {
    [fNom, fCat, fDesc, fDescCat, fPrix, fQte, fImg].forEach(function (champ) {
        champ.value = "";
        affe(champ, "");
    });
    [fCat, fDesc, fDescCat].forEach(deverrouiller);
});

//si le modal s'ouvre avec des valeurs (apres une erreur serveur)
synchroniserMedicament();
synchroniserCategorie(fCat, fDescCat);

// ============ FICHE / MODIFICATION ============

activerSuggestions(mCat, sugModifCat, categories.map(function (c) { return c.nom; }), function () {
    synchroniserCategorie(mCat, mDescCat);
});

//quand on clique sur une carte : on remplit la fiche avec les data- de la carte
modalModif.addEventListener("show.bs.modal", function (event) {
    const carte = event.relatedTarget;
    if (!carte) {
        return;
    }
    document.getElementById("modif_id_stock").value = carte.dataset.idStock;
    document.getElementById("suppr_id_stock").value = carte.dataset.idStock;
    document.getElementById("suppr_nom").textContent = carte.dataset.nom;

    mPrix.value = carte.dataset.prix.replace(".", ",");
    mQte.value = carte.dataset.quantite;
    mImg.value = "";
    mApercu.src = "../" + carte.dataset.image;

    [mNom, mCat, mDesc, mDescCat, mPrix, mQte, mImg].forEach(function (champ) {
        affe(champ, "");
    });

    if (carte.dataset.seule === "1") {
        //on est la seule pharmacie : on peut tout modifier
        mNom.value = carte.dataset.nom;
        mCat.value = carte.dataset.categorie;
        mDesc.value = carte.dataset.description;
        mDescCat.value = carte.dataset.descriptionCategorie;
        [mNom, mCat, mDesc, mDescCat].forEach(deverrouiller);
        synchroniserCategorie(mCat, mDescCat);
        mNote.classList.add("d-none");
    } else {
        //d'autres pharmacies l'ont : lecture seule
        verrouiller(mNom, carte.dataset.nom);
        verrouiller(mCat, carte.dataset.categorie);
        verrouiller(mDesc, carte.dataset.description);
        verrouiller(mDescCat, carte.dataset.descriptionCategorie);
        mNote.classList.remove("d-none");
    }
});

//controle saisie
formModif.addEventListener("submit", function (event) {
    event.preventDefault();
    let frmv = true;

    if (!verifierMedicament(mNom, mCat, mDesc, mDescCat)) {
        frmv = false;
    }
    if (!verifierPrixQuantiteImage(mPrix, mQte, mImg)) {
        frmv = false;
    }

    if (frmv) {
        formModif.submit();
    }
});

//bouton "retirer" : on ferme la fiche puis on ouvre la confirmation
document.getElementById("btnSupprimer").addEventListener("click", function () {
    modalModif.addEventListener("hidden.bs.modal", function () {
        new bootstrap.Modal(modalSuppr).show();
    }, { once: true });
    bootstrap.Modal.getInstance(modalModif).hide();
});
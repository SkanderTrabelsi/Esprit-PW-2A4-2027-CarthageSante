/* Validation JavaScript personnalisée — Carthage Santé */
(() => {
  "use strict";
  const rules = {
    sujet:{min:4,max:150,text:true,message:"Le sujet doit contenir entre 4 et 150 caractères."},
    titre:{min:5,max:150,text:true,message:"Le titre doit contenir entre 5 et 150 caractères."},
    localisation:{min:3,max:255,text:true,message:"Indiquez une localisation valide (3 à 255 caractères)."},
    description:{min:10,max:5000,text:true,message:"La description doit contenir entre 10 et 5000 caractères."},
    description_equipement:{min:5,max:2000,text:true,message:"Les détails doivent contenir entre 5 et 2000 caractères."},
    nom_equipement:{min:2,max:150,text:true,message:"Le nom du besoin doit contenir entre 2 et 150 caractères."},
    message:{min:5,max:3000,text:true,message:"La réponse doit contenir entre 5 et 3000 caractères."},
    quantite:{number:true,min:1,max:100000,message:"La quantité doit être un entier entre 1 et 100000."},
    id_alerte:{number:true,min:1,message:"Choisissez une alerte valide."},
    type_urgence:{select:true},niveau_priorite:{select:true},type_besoin:{select:true},
    groupe_sanguin:{select:true},categorie:{select:true},statut:{select:true}
  };
  const valueOf = el => String(el.value ?? "").trim();
  function paint(el,msg){
    el.classList.toggle("is-invalid",!!msg);
    el.classList.toggle("is-valid",!msg && valueOf(el).length>0);
    let box=el.parentElement.querySelector(":scope > .js-field-error");
    if(!box){box=document.createElement("div");box.className="js-field-error";box.setAttribute("aria-live","polite");el.insertAdjacentElement("afterend",box);}
    box.textContent=msg;box.hidden=!msg;
  }
  function check(el){
    if(!el.name || ["hidden","submit","button"].includes(el.type)) return true;
    const v=valueOf(el), r=rules[el.name]||{}; let msg="";
    if(!v) msg="Ce champ est obligatoire.";
    else if(r.number){const n=Number(v);if(!Number.isInteger(n)||n<r.min||(r.max&&n>r.max))msg=r.message;}
    else if(r.text&&(v.length<r.min||v.length>r.max))msg=r.message;
    else if(el.name==="groupe_sanguin"&&v!=="NA"&&!/^(A|B|AB|O)[+-]$/.test(v))msg="Groupe sanguin invalide.";
    else if(el.name==="groupe_sanguin"&&v==="NA"&&el.form.querySelector("[name=type_besoin]")?.value==="sang")msg="Pour un besoin de sang, sélectionnez un groupe sanguin précis.";
    else if(["titre","localisation"].includes(el.name)&&/[<>]/.test(v))msg="Les caractères < et > ne sont pas autorisés.";
    else if(["description","description_equipement","message","sujet","nom_equipement"].includes(el.name)&&/<script|javascript:/i.test(v))msg="Ce contenu n'est pas autorisé.";
    else if(el.tagName==="SELECT"&&!el.value)msg="Veuillez sélectionner une option.";
    paint(el,msg);return !msg;
  }
  document.querySelectorAll("form.js-validated-form").forEach(form=>{
    form.setAttribute("novalidate","novalidate");
    const fields=[...form.querySelectorAll("input[name],select[name],textarea[name]")];
    fields.forEach(el=>{if(el.type==="hidden")return;el.addEventListener("blur",()=>check(el));el.addEventListener("input",()=>{if(el.classList.contains("is-invalid"))check(el);});el.addEventListener("change",()=>{check(el);if(el.name==="type_besoin"){const blood=el.form.querySelector("[name=groupe_sanguin]");if(blood)check(blood);}});});
    form.addEventListener("submit",ev=>{let valid=true;fields.forEach(el=>{if(!check(el))valid=false;});if(!valid){ev.preventDefault();const first=form.querySelector(".is-invalid");if(first){first.focus();first.scrollIntoView({behavior:"smooth",block:"center"});}}});
  });
})();

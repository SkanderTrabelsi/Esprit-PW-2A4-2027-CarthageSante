// Contrôle de saisie : sert pour l'ajout ET la modification
document.getElementById('formOrd').addEventListener('submit', function (e) {
  let ok = true;

  // Affiche (ou efface) un message d'erreur, et mémorise s'il y a une erreur
  const show = (id, msg) => {
    document.getElementById(id).textContent = msg;
    if (msg) ok = false;
  };

  // Le select n'existe qu'à l'ajout (en modification, le rdv ne change pas)
  const rdv = document.getElementById('id_rendez_vous');
  if (rdv) {
    const opt = rdv.options[rdv.selectedIndex];
    if (rdv.value === '')
      show('err_rdv', 'Choisissez un rendez-vous.');
    else if (opt.dataset.statut !== 'termine')   // règle : rdv terminé seulement
      show('err_rdv', 'Ordonnance possible seulement pour un rendez-vous terminé.');
    else
      show('err_rdv', '');
  }

  const diag = document.getElementById('diagnostic').value.trim();
  show('err_diagnostic', diag.length < 3 ? 'Le diagnostic est obligatoire (3 caractères min).' : '');

  const contenu = document.getElementById('contenu').value.trim();
  show('err_contenu', contenu.length < 5 ? "Le contenu de l'ordonnance est obligatoire (5 caractères min)." : '');

  if (!ok) e.preventDefault();   // bloque l'envoi du formulaire
});
/* =========================================================
   Fonctions utilitaires
   ========================================================= */

// Ouvre ou ferme le formulaire contrôlé par un bouton (crayon ou « + Ajouter »)
function basculerFormulaire(bouton, ouvrir) {
  const formulaire = document.getElementById(bouton.getAttribute('aria-controls'));
  formulaire.hidden = !ouvrir;
  bouton.setAttribute('aria-expanded', String(ouvrir));

  if (ouvrir) {
    const champ = formulaire.querySelector('input[type="text"]');
    champ.focus();
    champ.select();
  } else {
    bouton.focus();
  }
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Crayon / « + Ajouter une catégorie » ---
function surClicOuvrir(e) {
  const bouton = e.currentTarget;
  basculerFormulaire(bouton, bouton.getAttribute('aria-expanded') !== 'true');
}

// --- « Annuler » ---
function surClicAnnuler(e) {
  const formulaire = e.currentTarget.closest('form');
  formulaire.reset();
  basculerFormulaire(document.querySelector(`[aria-controls="${formulaire.getAttribute('id')}"]`), false);
}

// --- Échap dans un formulaire : même effet qu'« Annuler » ---
function surToucheFormulaire(e) {
  if (e.key === 'Escape') {
    e.currentTarget.querySelector('[data-annuler]').click();
  }
}

// --- Suppression : demande de confirmation ---
function surEnvoiSuppression(e) {
  if (!window.confirm(e.currentTarget.dataset.confirmer)) {
    e.preventDefault();
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  document.querySelectorAll('.categories button[aria-controls]').forEach((bouton) => {
    bouton.addEventListener('click', surClicOuvrir);
  });
  document.querySelectorAll('.categories [data-annuler]').forEach((bouton) => {
    bouton.addEventListener('click', surClicAnnuler);
  });
  document.querySelectorAll('.categorie__formulaire').forEach((formulaire) => {
    formulaire.addEventListener('keydown', surToucheFormulaire);
  });
  document.querySelectorAll('form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiSuppression);
  });
}

window.addEventListener('load', setupListeners);

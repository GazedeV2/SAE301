/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Boutons qui ouvrent / ferment une ligne (détail des signalements, modification) ---
function surClicDeplier(e) {
  const bouton = e.currentTarget;
  const ligne = document.getElementById(bouton.getAttribute('aria-controls'));
  if (!ligne) return;
  const ouvrir = ligne.hidden;

  ligne.hidden = !ouvrir;
  bouton.setAttribute('aria-expanded', String(ouvrir));
  if (ouvrir) {
    ligne.querySelector('input:not([type="hidden"]), textarea')?.focus();
  }
}

// --- « Annuler » dans le formulaire de modification ---
function surClicAnnuler(e) {
  const ligne = e.currentTarget.closest('tr');
  const bouton = document.querySelector(`[aria-controls="${ligne.id}"]`);
  e.currentTarget.closest('form').reset();
  ligne.hidden = true;
  if (bouton) {
    bouton.setAttribute('aria-expanded', 'false');
    bouton.focus();
  }
}

// --- Clic sur une ligne : ouvre le contenu en contexte ---
function surClicLigne(e) {
  // On laisse les liens, boutons et champs faire leur travail normal
  if (e.target.closest('a, button, input, textarea, select, form, label')) return;
  window.location.href = e.currentTarget.dataset.href;
}

// --- Décisions risquées : demande de confirmation ---
function surEnvoiDecision(e) {
  const question = e.currentTarget.dataset.confirmation || e.currentTarget.dataset.confirmer;
  if (question && !window.confirm(question)) {
    e.preventDefault();
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  document.querySelectorAll('.signalements button[aria-controls]').forEach((bouton) => {
    bouton.addEventListener('click', surClicDeplier);
  });
  document.querySelectorAll('.signalements [data-annuler]').forEach((bouton) => {
    bouton.addEventListener('click', surClicAnnuler);
  });
  document.querySelectorAll('tr[data-href]').forEach((ligne) => {
    ligne.addEventListener('click', surClicLigne);
  });
  document.querySelectorAll('form[data-confirmation], form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiDecision);
  });
}

window.addEventListener('load', setupListeners);

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Changement de rôle : la liste se met à jour tout de suite ---
function surChangementRole(e) {
  e.currentTarget.form.requestSubmit();
}

// --- Suspension / réactivation : demande de confirmation ---
function surEnvoiDecision(e) {
  if (!window.confirm(e.currentTarget.dataset.confirmer)) {
    e.preventDefault();
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  document.getElementById('filtreRole').addEventListener('change', surChangementRole);
  document.querySelectorAll('form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiDecision);
  });
}

window.addEventListener('load', setupListeners);

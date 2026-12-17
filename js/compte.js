/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Suppression d'une création : demande de confirmation ---
function surEnvoiSuppression(e) {
  const titre = e.currentTarget.querySelector('[data-titre]').dataset.titre;
  const confirme = window.confirm(
    `Supprimer « ${titre} » ?\nLe tutoriel, ses captures et son fichier .nbt seront effacés définitivement.`
  );
  if (!confirme) {
    e.preventDefault();
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  document.querySelectorAll('form[data-supprimer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiSuppression);
  });
}

window.addEventListener('load', setupListeners);

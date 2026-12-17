/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Recherche : filtre les lignes du tableau pendant la saisie ---
function surSaisieRecherche(e) {
  const texte = e.currentTarget.value.trim().toLowerCase();
  const lignes = document.querySelectorAll('#listePresets tr');
  let visibles = 0;

  lignes.forEach((ligne) => {
    const correspond = ligne.dataset.nom.includes(texte);
    ligne.hidden = !correspond;
    if (correspond) visibles++;
  });

  document.getElementById('aucunResultat').hidden = visibles > 0;
  // Annonce le résultat aux lecteurs d'écran
  document.getElementById('resultatRecherche').textContent =
    `${visibles} preset${visibles > 1 ? 's' : ''} affiché${visibles > 1 ? 's' : ''}`;
}

// --- La touche Entrée ne recharge pas la page : le filtre est déjà appliqué ---
function surEnvoiRecherche(e) {
  e.preventDefault();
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
  // Le filtre en direct n'a de sens que si le tableau est affiché
  if (document.getElementById('listePresets')) {
    document.getElementById('recherchePreset').addEventListener('input', surSaisieRecherche);
    document.querySelector('.recherche-admin').addEventListener('submit', surEnvoiRecherche);
  }
  document.querySelectorAll('form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiSuppression);
  });
}

window.addEventListener('load', setupListeners);
